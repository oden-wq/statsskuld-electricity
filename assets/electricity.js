(() => {
'use strict';
const analyze = (rows, now) => {
  if (!rows.length) return null;
  let duration=0, total=0;
  for (const r of rows) { const seconds=(Date.parse(r.end)-Date.parse(r.start))/1000; duration+=seconds; total+=r.price*seconds; }
  return {min:rows.reduce((a,b)=>a.price<b.price?a:b), max:rows.reduce((a,b)=>a.price>b.price?a:b), average:total/duration, current:rows.find(r=>Date.parse(r.start)<=now&&Date.parse(r.end)>now)};
};
if (typeof module!=='undefined') module.exports={analyze};
if (typeof document==='undefined') return;
document.querySelectorAll('.statsskuld_electricity').forEach(root=>{
 const sv=root.dataset.language==='sv', unit=root.dataset.unit==='mwh'?'MWh':'kWh', factor=unit==='kWh'?1000:1;
 const $=s=>root.querySelector(s), status=$('.statsskuld_electricity-status'), content=$('.statsskuld_electricity-content');
 const number=new Intl.NumberFormat(sv?'sv-SE':'en-GB',{maximumFractionDigits:unit==='kWh'?4:2,minimumFractionDigits:2});
 let generation=0, current=null;
 const time=(date,tz)=>new Intl.DateTimeFormat(sv?'sv-SE':'en-GB',{hour:'2-digit',minute:'2-digit',timeZone:tz,timeZoneName:'short'}).format(new Date(date));
 const text=(selector,value)=>{$(selector).textContent=value;};
 function render(d){
  current=d; content.hidden=true;
  if(d?.zones){const previous=$('.statsskuld_electricity-zone').value||root.dataset.zone;$('.statsskuld_electricity-zone').replaceChildren(...Object.entries(d.zones).map(([code,meta])=>new Option(`${code} · ${meta.name}`,code,false,code===previous)));}
  const rows=d?.intervals;
  if(!Array.isArray(rows)||!rows.length){status.textContent=sv?'Priserna är inte publicerade eller tillgängliga för vald dag.':'Prices are not published or available for this day.';return;}
  const now=Date.now(), oldest=Math.min(...rows.map(r=>Date.parse(r.fetched_at)));
  if(!Number.isFinite(oldest)||now-oldest>48*3600000||!rows.every(r=>Number.isFinite(r.price)&&Date.parse(r.end)>Date.parse(r.start)&&r.currency===rows[0].currency)) {status.textContent=sv?'Prisunderlaget är för gammalt eller ofullständigt.':'Price data is stale or incomplete.';return;}
  const stats=analyze(rows,now), currency=rows[0].currency, fmt=p=>number.format(p/factor);
  status.textContent='';content.hidden=false;
  text('.statsskuld_electricity-hero-label',stats.current?(sv?'SPOTPRIS JUST NU':'SPOT PRICE NOW'):(sv?'DYGNSSNITT':'DAY AVERAGE'));
  text('.statsskuld_electricity-price',fmt(stats.current?stats.current.price:stats.average));text('.statsskuld_electricity-unit',`${currency} / ${unit}`);
  text('.statsskuld_electricity-current-time',stats.current?`${time(stats.current.start,d.timezone)} – ${time(stats.current.end,d.timezone)}`:d.zone);
  $('.statsskuld_electricity-stats').replaceChildren(...[[sv?'Lägst':'Lowest',stats.min.price,time(stats.min.start,d.timezone)],[sv?'Snitt':'Average',stats.average,sv?'Tidsvägt':'Time-weighted'],[sv?'Högst':'Highest',stats.max.price,time(stats.max.start,d.timezone)]].map(([label,value,detail])=>{const el=document.createElement('div');for(const [tag,t] of [['span',label],['strong',fmt(value)],['small',detail]]){const n=document.createElement(tag);n.textContent=t;el.append(n);}return el;}));
  const width=720,height=180,pad=8,low=Math.min(0,stats.min.price),high=Math.max(0,stats.max.price),span=high-low||1;
  const y=p=>height-pad-(p-low)/span*(height-2*pad),zero=y(0);
  const ns='http://www.w3.org/2000/svg',svg=document.createElementNS(ns,'svg');svg.setAttribute('viewBox',`0 0 ${width} ${height}`);svg.setAttribute('aria-hidden','true');
  rows.forEach((r,i)=>{const bar=document.createElementNS(ns,'rect');bar.setAttribute('x',i*width/rows.length+1);bar.setAttribute('width',Math.max(1,width/rows.length-2));bar.setAttribute('y',Math.min(y(r.price),zero));bar.setAttribute('height',Math.max(1,Math.abs(y(r.price)-zero)));bar.setAttribute('rx','2');bar.setAttribute('class',r===stats.current?'statsskuld_electricity-bar-current':r.price<0?'statsskuld_electricity-bar-negative':'statsskuld_electricity-bar');const title=document.createElementNS(ns,'title');title.textContent=`${time(r.start,d.timezone)}: ${fmt(r.price)} ${currency}/${unit}`;bar.append(title);svg.append(bar);});
  const axis=document.createElement('div');axis.className='statsskuld_electricity-axis';for(const t of [time(rows[0].start,d.timezone),`${fmt(stats.min.price)} – ${fmt(stats.max.price)} ${currency}/${unit}`,time(rows[rows.length-1].end,d.timezone)]){const item=document.createElement('span');item.textContent=t;axis.append(item);}$('.statsskuld_electricity-chart').replaceChildren(svg,axis);$('.statsskuld_electricity-chart').setAttribute('aria-label',`${sv?'Prisdiagram. Lägst':'Price chart. Lowest'} ${fmt(stats.min.price)}, ${sv?'högst':'highest'} ${fmt(stats.max.price)} ${currency}/${unit}.`);
  text('.statsskuld_electricity-date',`${new Intl.DateTimeFormat(sv?'sv-SE':'en-GB',{dateStyle:'long',timeZone:d.timezone}).format(new Date(d.delivery_date ? d.delivery_date+'T12:00:00Z' : rows[0].start))} · ${d.timezone} · ${sv?'Uppdaterat':'Updated'} ${time(new Date(oldest).toISOString(),d.timezone)}`);
  $('tbody').replaceChildren(...rows.map(r=>{const tr=document.createElement('tr');for(const t of [`${time(r.start,d.timezone)} – ${time(r.end,d.timezone)}`,`${fmt(r.price)} ${currency}/${unit}`]){const td=document.createElement('td');td.textContent=t;tr.append(td);}return tr;}));
 }
 async function refresh(){current=null;const id=++generation;content.hidden=true;status.textContent=sv?'Hämtar priser…':'Loading prices…';try{const url=new URL(root.dataset.endpoint);url.searchParams.set('zone',$('.statsskuld_electricity-zone').value||root.dataset.zone);url.searchParams.set('day',$('.statsskuld_electricity-day').value);const r=await fetch(url,{credentials:'same-origin',signal:AbortSignal.timeout(12000)});if(!r.ok)throw Error();const d=await r.json();if(id===generation)render(d);}catch(e){if(id===generation)status.textContent=sv?'Priser är inte tillgängliga just nu. Försök igen senare.':'Prices are currently unavailable. Please try again later.';}}
 $('.statsskuld_electricity-zone').addEventListener('change',refresh);$('.statsskuld_electricity-day').addEventListener('change',refresh);
 let initial=null;try{initial=JSON.parse(root.dataset.snapshot);}catch(e){}
 setInterval(()=>{if(current)render(current);},60000);
 setInterval(refresh,300000);
 if(initial)render(initial);else{ $('.statsskuld_electricity-zone').add(new Option(root.dataset.zone,root.dataset.zone));render(null); }
});
})();
