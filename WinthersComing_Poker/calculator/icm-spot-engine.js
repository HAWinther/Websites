/* One preflop shove, one possible caller, all other players fold. */
(function(root){
'use strict';
const ICM=root.ICM||(typeof require==='function'?require('./icm-engine.js'):null);
const Poker=root.Poker||(typeof require==='function'?require('./engine.js'):null);
const R=root.PokerRanges||(typeof require==='function'?require('./holdem-ranges.js'):null);
const sum=a=>a.reduce((s,x)=>s+x,0);
function parseHero(text){
 const clean=String(text).trim().replace(/10/g,'T').replace(/♠/g,'s').replace(/♥/g,'h').replace(/♦/g,'d').replace(/♣/g,'c').replace(/\s+/g,'');
 const m=clean.match(/^([2-9TJQKA])([shdc])([2-9TJQKA])([shdc])$/i);
 if(m){const card=(r,s)=>'shdc'.indexOf(s.toLowerCase())*13+'23456789TJQKA'.indexOf(r.toUpperCase());const h=[card(m[1],m[2]),card(m[3],m[4])];if(h[0]===h[1])throw Error('Hero cannot hold the same card twice.');return h;}
 if(!/^(?:([2-9TJQKA])\1|[2-9TJQKA]{2}[so])$/i.test(clean))throw Error('Enter two hole cards (As Kh), a pair (AA), or a suited/offsuit class (AKs / AKo).');
 const weights=R.parse(clean),c=R.COMBOS.find(c=>weights[c.id]>0);if(!c)throw Error('Invalid hero hand.');return[c.a,c.b];
}
function outcomeValues(stacks,prizes){
 const alive=stacks.map((x,i)=>({x,i})).filter(p=>p.x>0),dead=stacks.length-alive.length;
 if(dead>1)throw Error('Only one elimination per heads-up pot is supported.');
 const out=stacks.map(()=>prizes[stacks.length-1]??0);
 ICM.exact(alive.map(p=>p.x),prizes.slice(0,alive.length)).rows.forEach((p,j)=>out[alive[j].i]=p.equity);
 return out;
}
function calculate(s){
 const {stacks,prizes,hero,jammer,sbSeat,bbSeat}=s,n=stacks?.length;
 if(!Number.isInteger(n)||n<2||n>10)throw Error('Enter 2–10 players at the final table.');
 ICM.validate(stacks,prizes);if(prizes.length>n)throw Error('Enter only prizes for players still at the table.');
 for(const i of [hero,jammer,sbSeat,bbSeat])if(!Number.isInteger(i)||i<0||i>=n)throw Error('Choose valid player seats.');
 if(hero===jammer)throw Error('Hero and jammer must be different players.');
 if(sbSeat===bbSeat)throw Error('Small blind and big blind must be different players.');
 for(const k of ['smallBlind','bigBlind','ante','bbAnte'])if(!Number.isFinite(s[k])||s[k]<0)throw Error('Blinds and antes must be finite and non-negative.');
 if(s.bigBlind<=0||s.smallBlind>s.bigBlind)throw Error('Use a positive big blind and a small blind no larger than it.');
 const antes=stacks.map((_,i)=>s.ante+(i===bbSeat?s.bbAnte:0)),live=stacks.map((_,i)=>i===sbSeat?s.smallBlind:i===bbSeat?s.bigBlind:0);
 const behind=stacks.map((x,i)=>x-antes[i]-live[i]);
 if(behind.some(x=>x<=0))throw Error('Each stack must exceed its posted blinds and antes. Forced all-ins need a multi-pot model.');
 const pot=sum(antes)+sum(live),matched=Math.min(stacks[hero]-antes[hero],stacks[jammer]-antes[jammer]);
 const call=matched-live[hero],jamUsed=matched-live[jammer];
 if(call<=0||jamUsed<0)throw Error('The shove must leave a positive call amount after the posted blinds.');
 const contested=pot+call+jamUsed;
 const fold=behind.slice();fold[jammer]+=pot;
 const base=behind.slice();base[hero]-=call;base[jammer]-=jamUsed;
 const win=base.slice(),lose=base.slice(),tie=base.slice();win[hero]+=contested;lose[jammer]+=contested;tie[hero]+=contested/2;tie[jammer]+=contested/2;
 const clean=a=>a.map(x=>Math.abs(x)<sum(stacks)*1e-12?0:x);
 const outcomes={};for(const [key,raw]of Object.entries({fold,win,lose,tie})){const a=clean(raw);outcomes[key]={stacks:a,values:outcomeValues(a,prizes)};}
 const F=outcomes.fold.values[hero],W=outcomes.win.values[hero],L=outcomes.lose.values[hero],T=outcomes.tie.values[hero],span=W-L;
 const requiredWin=span>1e-12?(F-L)/span:null;
 return{outcomes,hero,jammer,pot,call,contested,matched,behind,antes,live,unmatchedReturned:behind[jammer]-jamUsed,foldValue:F,winValue:W,loseValue:L,tieValue:T,requiredWin,chipRequired:call/contested,riskPremium:requiredWin===null?null:requiredWin-call/contested,totalChips:sum(stacks)};
}
function valueFromRates(spot,win,tie){
 if(!Number.isFinite(win)||!Number.isFinite(tie)||win<0||tie<0||win+tie>1+1e-9)throw Error('Invalid showdown probabilities.');
 const lose=Math.max(0,1-win-tie),callValue=win*spot.winValue+tie*spot.tieValue+lose*spot.loseValue;
 return{win,tie,lose,equity:win+tie/2,callValue,delta:callValue-spot.foldValue};
}
function seeded(seed){return()=>{seed|=0;seed=(seed+0x6D2B79F5)|0;let t=Math.imul(seed^seed>>>15,1|seed);t=t+Math.imul(t^t>>>7,61|t)^t;return((t^t>>>14)>>>0)/4294967296;};}
// Stratify by each legal physical opponent combo; reuse its estimate for every nested range.
function profile(hero,samples=256,seed=42,progress=()=>{}){
 if(!Array.isArray(hero)||hero.length!==2||hero[0]===hero[1]||hero.some(c=>!Number.isInteger(c)||c<0||c>=52))throw Error('Choose two distinct hero cards.');
 if(!Number.isInteger(samples)||samples<16||samples>4096)throw Error('Use 16–4,096 boards per opponent combo.');
 const combos=R.COMBOS.filter(c=>!hero.includes(c.a)&&!hero.includes(c.b)),random=seeded(seed),entries=[];
 combos.forEach((c,index)=>{
  const hand=[c.a,c.b],deck=Array.from({length:52},(_,i)=>i).filter(i=>!hero.includes(i)&&i!==c.a&&i!==c.b),board=Array(5);let win=0,tie=0;
  for(let trial=0;trial<samples;trial++){
   // Partial Fisher–Yates, undone after each board so every trial is independent.
   const swaps=[];for(let j=0;j<5;j++){const k=j+Math.floor(random()*(48-j));swaps.push(k);[deck[j],deck[k]]=[deck[k],deck[j]];board[j]=deck[j];}
   const h=Poker.rank(hero,board,'holdem'),v=Poker.rank(hand,board,'holdem');if(h>v)win++;else if(h===v)tie++;
   for(let j=4;j>=0;j--){const k=swaps[j];[deck[j],deck[k]]=[deck[k],deck[j]];}
  }
  entries.push({id:c.id,label:c.label,win:win/samples,tie:tie/samples,samples});if((index+1)%10===0)progress((index+1)/combos.length);
 });progress(1);return{hero:hero.slice(),samples,seed,entries,total:combos.length*samples};
}
function aggregate(profile,weights,spot){
 let mass=0,win=0,tie=0,variance=0,count=0;
 for(const e of profile.entries){const w=weights[e.id];if(!(w>0))continue;count++;mass+=w;win+=w*e.win;tie+=w*e.tie;
  const u=spot.winValue-spot.loseValue,t=spot.tieValue-spot.loseValue,mean=e.win*u+e.tie*t;
  variance+=w*w*Math.max(0,e.win*u*u+e.tie*t*t-mean*mean)/(e.samples-1);
 }
 if(!mass)throw Error('The jam range has no combinations after hero blockers.');
 const result=valueFromRates(spot,win/mass,tie/mass);return{...result,mass,count,margin:1.96*Math.sqrt(variance)/mass};
}
function scan(profile,spot){
 let order=root.HoldemOrder;if(!order&&typeof require==='function')order=require('./holdem-order.js');
 const byClass=new Map();for(const e of profile.entries){if(!byClass.has(e.label))byClass.set(e.label,[]);byClass.get(e.label).push(e);}
 let nominal=0,mass=0,numerator=0,intervalStart=null;const intervals=[],points=[];
 for(const name of order.classes){
  const size=R.BY_CLASS[name].length,list=byClass.get(name)??[],a=nominal/1326*100,b=(nominal+size)/1326*100;
  const change=sum(list.map(e=>valueFromRates(spot,e.win,e.tie).delta)),previous=numerator;
  if(mass===0&&list.length&&change>0)intervalStart=a;
  if(mass>0&&previous<=0&&previous+change>0)intervalStart=a+(b-a)*(-previous/change);
  if(previous>0&&previous+change<=0){intervals.push({from:intervalStart??a,to:a+(b-a)*(-previous/change)});intervalStart=null;}
  nominal+=size;mass+=list.length;numerator+=change;
  if(mass)points.push({percent:b,delta:numerator/mass});
 }
 if(numerator>0)intervals.push({from:intervalStart??0,to:100});
 return{intervals,points,firstProfitable:intervals[0]?.from??null};
}
const api={parseHero,outcomeValues,calculate,valueFromRates,profile,aggregate,scan};root.ICMSpot=api;if(typeof module!=='undefined')module.exports=api;
})(typeof self!=='undefined'?self:globalThis);
