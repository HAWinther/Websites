importScripts('engine.js?v=single-draw-1','holdem-order.js?v=ranges-1','holdem-ranges.js?v=ranges-1','icm-engine.js?v=icm-2','icm-spot-engine.js?v=spot-1');
function scanReport(profile,spot){const report=ICMSpot.scan(profile,spot);report.boundaries=report.intervals.map(i=>({percent:i.from,...ICMSpot.aggregate(profile,PokerRanges.fromPercent(Math.max(.0001,i.from)),spot)}));return report;}
onmessage=e=>{try{
 const {scenario,hero,range,scan,samples}=e.data,spot=ICMSpot.calculate(scenario),cards=ICMSpot.parseHero(hero);
 if(scan){const profile=ICMSpot.profile(cards,samples,42,p=>postMessage({progress:p}));postMessage({result:{spot,cards,range:ICMSpot.aggregate(profile,PokerRanges.parse(range),spot),scan:scanReport(profile,spot),deals:profile.total,stratified:true}});}
 else{const r=PokerRanges.calculate({game:'holdem',hands:[cards,[null,null]],ranges:[null,range],board:Array(5).fill(null),dead:[],samples:50000,seed:42},p=>postMessage({progress:p}));const {win,tie}=r.stats[0],value=ICMSpot.valueFromRates(spot,win,tie),u=spot.winValue-spot.loseValue,t=spot.tieValue-spot.loseValue,mean=win*u+tie*t;postMessage({result:{spot,cards,range:{...value,margin:1.96*Math.sqrt(Math.max(0,win*u*u+tie*t*t-mean*mean)/r.total),count:r.availableCombos[1]},deals:r.total,stratified:false}});}
}catch(e){postMessage({error:e.message});}};
