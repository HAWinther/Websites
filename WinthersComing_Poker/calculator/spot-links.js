/* Versioned calculator setups stored entirely in the URL fragment. */
(function () {
'use strict';
function encode(value) { return btoa(Array.from(new TextEncoder().encode(JSON.stringify(value)), b=>String.fromCharCode(b)).join('')).replace(/\+/g,'-').replace(/\//g,'_').replace(/=+$/,''); }
function decode(text) {
  if (text.length > 1000000 || !/^[A-Za-z0-9_-]+$/.test(text)) throw Error('Invalid or oversized spot link.');
  return JSON.parse(new TextDecoder('utf-8',{fatal:true}).decode(Uint8Array.from(atob(text.replace(/-/g,'+').replace(/_/g,'/')), c=>c.charCodeAt(0))));
}
function fields(ids) { return Object.fromEntries(ids.map(id=>{const e=document.getElementById(id);return [id,e.type==='checkbox'?e.checked:e.value];})); }
function checkFields(values,ids) {
  if (!values || typeof values!=='object') throw Error('Missing spot fields.');
  for(const id of ids){const e=document.getElementById(id),v=values[id];
    if(e.type==='checkbox' ? typeof v!=='boolean' : typeof v!=='string'||v.length>200000) throw Error('Invalid field: '+id);
    if(e.tagName==='SELECT' && !Array.from(e.options).some(o=>o.value===v)) throw Error('Invalid selection: '+id);
  }
}
function putFields(values,ids) { for(const id of ids){const e=document.getElementById(id);if(e.type==='checkbox')e.checked=values[id];else e.value=values[id];} }
function init(adapter) {
  const panel=document.createElement('details');panel.className='panel spot-links';
  panel.innerHTML='<summary>Save / share / load spot</summary><p class="hint">Create a link to save or share this setup. Opening it restores the inputs; calculate again for results. Anyone with the link can read the setup.</p><button type="button" id="createSpotLink">Create share link</button><label for="savedSpotLink">Spot link</label><textarea id="savedSpotLink" rows="2" spellcheck="false" placeholder="Create a link or paste a saved spot link"></textarea><div class="line"><button type="button" id="copySpotLink">Copy link</button><button type="button" id="loadSpotLink">Load spot</button></div><p id="spotLinkStatus" role="status" aria-live="polite"></p>';
  const header=document.querySelector('main header');if(header)header.after(panel);else document.querySelector('main').prepend(panel);
  const input=panel.querySelector('textarea'),status=panel.querySelector('#spotLinkStatus');
  function restore(link){
    const url=new URL(link,location.href),raw=new URLSearchParams(url.hash.slice(1)).get('spot');if(!raw)throw Error('This link does not contain a saved spot.');
    const saved=decode(raw);if(saved.v!==1)throw Error('Unsupported spot-link version.');
    if(saved.tool!==adapter.tool)throw Error('Open this link in its matching calculator ('+saved.tool+').');
    adapter.restore(saved.data);status.textContent='Spot loaded. Calculate to see results.';
  }
  panel.querySelector('#createSpotLink').onclick=()=>{try{let url=new URL(location.href);try{if(parent!==window&&parent.location.origin===location.origin)url=new URL(parent.location.href);}catch{}url.searchParams.delete('embed');url.searchParams.delete('v');url.hash='spot='+encode({v:1,tool:adapter.tool,data:adapter.capture()});input.value=url.href;status.textContent='Link created. Copy it to share or keep it for later.';}catch(e){status.textContent=e.message;}};
  panel.querySelector('#copySpotLink').onclick=async()=>{if(!input.value){status.textContent='Create a share link first.';return;}try{await navigator.clipboard.writeText(input.value);status.textContent='Link copied.';}catch{input.focus();input.select();status.textContent='Select and copy the link above.';}};
  panel.querySelector('#loadSpotLink').onclick=()=>{try{restore(input.value);}catch(e){status.textContent=e.message;}};
  if(new URLSearchParams(location.hash.slice(1)).has('spot')){panel.open=true;input.value=location.href;try{restore(location.href);}catch(e){status.textContent='Could not load spot: '+e.message;}}
}
window.PokerSpotLinks={init,fields,checkFields,putFields};
})();
