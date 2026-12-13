'use strict';
const byId=id=>document.getElementById(id),percent=x=>(100*x).toFixed(2)+'%',amount=x=>x.toFixed(3);
let stacks=[30,5,20],roles={hero:2,jammer:0,sbSeat:1,bbSeat:2},activeWorker=null;
let lastScan=null,gridHero=null;
const roleFields={spotHero:'hero',spotJammer:'jammer',spotSBSeat:'sbSeat',spotBBSeat:'bbSeat'};
function halt(){activeWorker?.terminate();activeWorker=null;byId('spotRun').disabled=false;byId('spotCancel').hidden=true;byId('spotProgress').hidden=true;}
function invalidate(){halt();byId('spotResults').innerHTML='<p>Scenario changed. Calculate to update the result.</p>';byId('spotOutcomes').hidden=true;byId('spotGridPanel').hidden=true;lastScan=null;byId('spotStatus').textContent='Ready when you are.';updatePot();}
function scenario(){return{stacks:stacks.slice(),prizes:ICM.parsePayouts(byId('spotPrizes').value),...roles,smallBlind:Number(byId('spotSB').value),bigBlind:Number(byId('spotBB').value),ante:Number(byId('spotAnte').value),bbAnte:Number(byId('spotBBAnte').value)};}
function updatePot(){
 const sb=Number(byId('spotSB').value),bb=Number(byId('spotBB').value),ante=Number(byId('spotAnte').value),bba=Number(byId('spotBBAnte').value);
 const value=sb+bb+ante*stacks.length+bba;byId('spotPot').textContent=Number.isFinite(value)?value.toFixed(2)+' bb':'—';
}
function renderSeats(){
 const n=stacks.length,cols=Math.ceil(n/2);byId('spotSeats').style.setProperty('--seat-columns',cols);byId('spotSeats').replaceChildren();
 for(const[id,key]of Object.entries(roleFields)){
  const select=byId(id);select.replaceChildren();stacks.forEach((_,i)=>{const o=document.createElement('option');o.value=i;o.textContent='Player '+(i+1);select.append(o);});select.value=roles[key];
 }
 stacks.forEach((stack,i)=>{
  const seat=document.createElement('div');seat.className='spot-seat'+(i===roles.hero?' is-hero':'')+(i===roles.jammer?' is-jammer':'');seat.style.gridRow=i<cols?'1':'3';seat.style.gridColumn=i%cols+1;
  const title=document.createElement('strong');title.textContent='Player '+(i+1);
  const role=document.createElement('div');role.className='spot-role';const labels=[];if(i===roles.hero)labels.push('Hero');if(i===roles.jammer)labels.push('Jams');if(i===roles.sbSeat)labels.push('SB');if(i===roles.bbSeat)labels.push('BB');if(i!==roles.hero&&i!==roles.jammer)labels.push('Folds');role.textContent=labels.join(' · ');
  const label=document.createElement('label');label.htmlFor='spotStack'+i;label.textContent='Starting stack (bb)';
  const input=document.createElement('input');input.id=label.htmlFor;input.type='number';input.min='0.01';input.step='0.5';input.value=stack;input.setAttribute('aria-label','Player '+(i+1)+' starting stack');input.oninput=()=>{stacks[i]=Number(input.value);invalidate();};
  seat.append(title,role,label,input);byId('spotSeats').append(seat);
 });updatePot();
}
function previewCards(){
 byId('spotCardsPreview').replaceChildren();try{for(const c of ICMSpot.parseHero(byId('spotCards').value)){const el=document.createElement('span');el.className='spot-card'+([1,2].includes(Math.floor(c/13))?' red':'');el.textContent='23456789TJQKA'[c%13]+['♠','♥','♦','♣'][Math.floor(c/13)];byId('spotCardsPreview').append(el);}}catch{}
}
function showBase(spot){
 const threshold=spot.requiredWin===null?'No unique threshold':percent(spot.requiredWin);
 byId('spotResults').innerHTML='<div class="spot-metric"><span>ICM required win probability · ignoring ties</span><strong>'+threshold+'</strong></div><div class="spot-equity-line">Chip-EV threshold: '+percent(spot.chipRequired)+'<br>ICM risk premium: '+(spot.riskPremium===null?'—':(spot.riskPremium*100).toFixed(2)+' percentage points')+'<br>Call: '+amount(spot.call)+' bb · Contested pot: '+amount(spot.contested)+' bb<br>Jammer’s uncalled chips: '+amount(spot.unmatchedReturned)+' bb</div><div class="spot-equity-detail" id="spotHandResult"><p>Evaluating hero against the jam range…</p></div>';
 byId('spotOutcomeRows').replaceChildren();for(const[key,name]of Object.entries({fold:'Hero folds',win:'Hero calls and wins',lose:'Hero calls and loses',tie:'Hero calls and ties'})){const out=spot.outcomes[key],tr=document.createElement('tr');for(const text of [name,out.stacks.map(amount).join(' / '),amount(out.values[spot.hero])]){const td=document.createElement('td');td.textContent=text;tr.append(td);}byId('spotOutcomeRows').append(tr);}byId('spotOutcomes').hidden=false;
}
function jamRangeSummary(intervals){
 const ranges=intervals.filter(x=>x.from<100 && x.to>x.from);
 if(!ranges.length)return 'Always a fold';
 if(ranges.length===1){
  const {from,to}=ranges[0];
  if(from===0 && to===100)return 'Always a profitable call';
  if(to===100)return 'Profitable to call if opponent jams more than top '+from.toFixed(2)+'% of hands';
  if(from===0)return 'Profitable to call if opponent jams less than top '+to.toFixed(2)+'% of hands';
 }
 return 'Profitable to call if opponent jams '+ranges.map(({from,to})=>from===0?'less than top '+to.toFixed(2)+'% of hands':to===100?'more than top '+from.toFixed(2)+'% of hands':'between top '+from.toFixed(2)+'% and top '+to.toFixed(2)+'% of hands').join(' or ');
}
function showRange(result){
 const r=result.range,near=Math.abs(r.delta)<=r.margin,decision=near?'Too close to resolve':r.delta>0?'Call has higher ICM value':'Fold has higher ICM value';
 const out=document.createElement('div');out.className='spot-decision';const title=document.createElement('strong');title.textContent=decision;out.append(title);
 const p=document.createElement('p');p.textContent='Jam range: '+byId('spotRange').value+' · '+r.count+' legal combos after hero blockers.';out.append(p);
 const detail=document.createElement('div');detail.className='spot-equity-line';detail.innerHTML='Hero showdown equity: '+percent(r.equity)+'<br>Win '+percent(r.win)+' · Tie '+percent(r.tie)+' · Lose '+percent(r.lose)+'<br>Call ICM value: '+amount(r.callValue)+'<br>Fold ICM value: '+amount(result.spot.foldValue)+'<br><strong>Call − fold: '+(r.delta>=0?'+':'')+amount(r.delta)+'</strong><br>Approx. 95% MC margin: ±'+amount(r.margin)+' prize units';out.append(detail);
 byId('spotHandResult').replaceChildren(out);
 if(result.scan){
  lastScan=result.scan;gridHero=result.cards;showJamGrid(result.scan.firstProfitable??100);
  const block=document.createElement('div');const h=document.createElement('h3');h.textContent='Profitable top-% jam ranges';block.append(h);
  const note=document.createElement('p');note.className='hint';note.textContent=jamRangeSummary(result.scan.intervals);block.append(note);
  const caution=document.createElement('p');caution.className='hint';caution.textContent='Estimated crossings under the stored top-hand model. Monte Carlo noise can move the boundaries or create small intervals; this is not an exact minimum jam frequency. A different range with the same percentage may give a different answer.';block.append(caution);
  const table=document.createElement('table');table.className='spot-range-table';table.innerHTML='<thead><tr><th>Top range</th><th>Call − fold</th></tr></thead>';const tbody=document.createElement('tbody');
  for(const pc of [5,10,20,30,50,75,100]){const p=result.scan.points.reduce((best,x)=>Math.abs(x.percent-pc)<Math.abs(best.percent-pc)?x:best);const row=document.createElement('tr');for(const text of [p.percent.toFixed(1)+'%',(p.delta>=0?'+':'')+amount(p.delta)]){const td=document.createElement('td');td.textContent=text;row.append(td);}tbody.append(row);}table.append(tbody);block.append(table);byId('spotHandResult').append(block);
 }
}
byId('spotRun').onclick=()=>{
 halt();try{
  const s=scenario(),spot=ICMSpot.calculate(s);ICMSpot.parseHero(byId('spotCards').value);PokerRanges.parse(byId('spotRange').value);showBase(spot);
  const scan=byId('spotScan').checked;byId('spotRun').disabled=true;byId('spotCancel').hidden=false;byId('spotProgress').hidden=false;byId('spotProgress').value=0;byId('spotStatus').textContent=scan?'Scanning all nested top-% ranges…':'Evaluating the jam range…';
  activeWorker=new Worker('icm-spot-worker.js?v=spot-1');activeWorker.onmessage=e=>{if('progress'in e.data){byId('spotProgress').value=e.data.progress;byId('spotStatus').textContent='Evaluating… '+Math.round(e.data.progress*100)+'%';return;}halt();if(e.data.error){byId('spotStatus').textContent=e.data.error;byId('spotHandResult').textContent='No hand-EV result. Fix the range and try again.';return;}showRange(e.data.result);byId('spotStatus').textContent='Complete · Exact ICM + '+e.data.result.deals.toLocaleString()+' Monte Carlo deals';};
  activeWorker.onerror=()=>{halt();byId('spotStatus').textContent='Calculation failed. Please try again.';};activeWorker.postMessage({scenario:s,hero:byId('spotCards').value,range:byId('spotRange').value,scan,samples:Number(byId('spotScanSamples').value)});
 }catch(e){byId('spotStatus').textContent=e.message;}
};
byId('spotCancel').onclick=()=>{halt();byId('spotStatus').textContent='Calculation cancelled. ICM outcome values remain valid; hand EV was not completed.';byId('spotHandResult').textContent='Range calculation cancelled.';};
for(const[id,key]of Object.entries(roleFields))byId(id).onchange=()=>{roles[key]=Number(byId(id).value);renderSeats();invalidate();};
for(const id of ['spotSB','spotBB','spotAnte','spotBBAnte','spotPrizes','spotRange','spotScanSamples','spotScan'])byId(id).oninput=invalidate;
byId('spotCards').oninput=()=>{previewCards();invalidate();};
byId('spotCount').onchange=()=>{const n=Number(byId('spotCount').value);stacks=Array.from({length:n},(_,i)=>stacks[i]??20);for(const key of Object.keys(roles))roles[key]=Math.min(roles[key],n-1);if(roles.hero===roles.jammer)roles.jammer=(roles.hero+1)%n;if(roles.sbSeat===roles.bbSeat)roles.sbSeat=(roles.bbSeat+n-1)%n;renderSeats();invalidate();};
byId('spotExample').onclick=()=>{stacks=[30,5,20];roles={hero:2,jammer:0,sbSeat:1,bbSeat:2};byId('spotCount').value=3;for(const[id,value]of Object.entries({spotSB:.5,spotBB:1,spotAnte:0,spotBBAnte:0,spotPrizes:'70, 30',spotCards:'AKo',spotRange:'20%'}))byId(id).value=value;byId('spotScan').checked=true;renderSeats();previewCards();invalidate();};
renderSeats();previewCards();

function showJamGrid(value){
 const pc=Math.max(0,Math.min(100,value)),weights=PokerRanges.fromPercent(pc),panel=byId('spotGridPanel');panel.hidden=false;
 byId('spotGridPercent').value=Number(pc.toFixed(4));
 const cutoff=lastScan?.firstProfitable,atCutoff=cutoff!==null&&cutoff!==undefined&&Math.abs(pc-cutoff)<.0001;
 byId('spotGridTitle').textContent=atCutoff?'Estimated break-even top '+(cutoff<.005?'0+':cutoff.toFixed(2))+'% jam range':'Opponent’s top '+pc.toFixed(2)+'% range';
 byId('spotGridReset').disabled=cutoff===null||cutoff===undefined;
 const boundary=lastScan?.boundaries?.[0];
 byId('spotGridNote').textContent=cutoff===null?'No profitable top-% jam range was found for this hand and ICM spot. The displayed range is for inspection; it is not a break-even solution.':atCutoff?'Estimated minimum x under our stored ordering: '+(cutoff<.005?'approaches 0%':cutoff.toFixed(2)+'%')+'. '+(boundary?'Approx. 95% Monte Carlo margin at this boundary: ±'+amount(boundary.margin)+' prize units. ':'')+'The boundary is approximate; the scan lists any later intervals that stop being profitable.':'Inspecting this range only. The estimated first break-even boundary remains '+(cutoff<.005?'0+':cutoff.toFixed(2))+'%.';
 let mass=0;byId('spotJamGrid').replaceChildren();
 const rows=Array.from({length:13},()=>{const row=document.createElement('div');row.setAttribute('role','row');row.className='spot-grid-row';byId('spotJamGrid').append(row);return row;});
 PokerRanges.CLASSES.forEach((name,index)=>{
  const ids=PokerRanges.BY_CLASS[name],w=PokerRanges.classWeight(weights,name),legal=ids.filter(id=>{const c=PokerRanges.COMBOS[id];return !gridHero.includes(c.a)&&!gridHero.includes(c.b);});mass+=legal.reduce((a,id)=>a+weights[id],0);
  const cell=document.createElement('div');cell.className='range-cell '+(name.length===2?'pair':name.endsWith('s')?'suited':'offsuit')+(w>=.999999?' chosen':w>0?' mixed':'')+(!legal.length?' blocked':'');cell.style.setProperty('--weight',(w*100)+'%');cell.setAttribute('role','gridcell');cell.tabIndex=0;
  cell.textContent=name;const label=name+' · '+(w*100).toFixed(2)+'% weight · '+legal.length+' of '+ids.length+' legal combos after hero blockers';cell.title=label;cell.setAttribute('aria-label',label);rows[Math.floor(index/13)].append(cell);
 });
 byId('spotGridMass').textContent=(1326*pc/100).toFixed(2)+' weighted combos before blockers · '+mass.toFixed(2)+' after hero blockers';
}
byId('spotGridPercent').oninput=()=>{const value=Number(byId('spotGridPercent').value);if(lastScan&&Number.isFinite(value)&&value>=0&&value<=100)showJamGrid(value);};
byId('spotGridReset').onclick=()=>{if(lastScan?.firstProfitable!==null)showJamGrid(lastScan.firstProfitable);};

const ftSavedFields=['spotSB','spotBB','spotAnte','spotBBAnte','spotPrizes','spotCards','spotRange','spotScan','spotScanSamples'];
PokerSpotLinks.init({tool:'final-table',capture:()=>({stacks:stacks.slice(),roles:{...roles},fields:PokerSpotLinks.fields(ftSavedFields)}),restore:data=>{
 if(!data||!Array.isArray(data.stacks)||data.stacks.length<2||data.stacks.length>10||data.stacks.some(s=>!Number.isFinite(s)||s<=0))throw Error('Invalid stacks.');
 PokerSpotLinks.checkFields(data.fields,ftSavedFields);
 const nextRoles={};for(const key of Object.values(roleFields)){const value=data.roles?.[key];if(!Number.isInteger(value)||value<0||value>=data.stacks.length)throw Error('Invalid seat.');nextRoles[key]=value;}
 ICMSpot.parseHero(data.fields.spotCards);PokerRanges.parse(data.fields.spotRange);
 ICMSpot.calculate({stacks:data.stacks,prizes:ICM.parsePayouts(data.fields.spotPrizes),...nextRoles,smallBlind:Number(data.fields.spotSB),bigBlind:Number(data.fields.spotBB),ante:Number(data.fields.spotAnte),bbAnte:Number(data.fields.spotBBAnte)});
 halt();stacks=data.stacks.slice();roles=nextRoles;byId('spotCount').value=stacks.length;PokerSpotLinks.putFields(data.fields,ftSavedFields);renderSeats();previewCards();invalidate();
}});
