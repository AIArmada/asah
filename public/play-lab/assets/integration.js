/* ASAH Play Lab: cross-game progress, discoverability and local-only recommendations.
   Does not touch any of the four puzzle state machines. */
(()=>{'use strict';
const levels={cube:6,prism:4,shadow:5,fold:4};
const read=k=>{try{return JSON.parse(localStorage.getItem(k)||'null')}catch{return null}};
const countCube=()=>{try{return Math.max(0,Number(localStorage.getItem('asah-cube-solves')||0))}catch{return 0}};
const progress=()=>{const solved=read('asahlab:solved')||{};return Object.keys(levels).map(id=>({id,cleared:id==='cube'?countCube()>0:(Number(solved[id])||0)>0,levels:id==='cube'?countCube():Math.min(levels[id],Number(solved[id])||0)}))};
const launch=()=>{const list=progress(),total=list.filter(g=>g.cleared).length;
document.querySelectorAll('[data-asah-lab-progress]').forEach(el=>el.textContent=total?total+' of 4 puzzles explored. Keep your curiosity going.':'Pick a puzzle. Your progress stays on this device.');
document.querySelectorAll('[data-lab-overall]').forEach(el=>el.textContent=total+' / 4');
document.querySelectorAll('[data-progress-game]').forEach(el=>{const g=list.find(p=>p.id===el.dataset.progressGame);if(!g)return;el.dataset.cleared=String(g.cleared);const d=el.querySelector('[data-progress-text]');if(d)d.textContent=g.cleared?(g.id==='cube'?g.levels+' solves':g.levels+' / '+levels[g.id]+' levels'):'Not yet played'});
const unseen=list.find(g=>!g.cleared);const pick=unseen||list[(Math.floor(Date.now()/86400000)%list.length)];
document.querySelectorAll('[data-lab-suggested]').forEach(a=>{a.href='/play-lab/'+pick.id+'/';a.textContent=unseen?'Next to try: '+pick.id.toUpperCase()+' ↗':'Another round: '+pick.id.toUpperCase()+' ↗'});
};
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',launch,{once:true});else launch();
window.addEventListener('pageshow',launch);
document.addEventListener('livewire:navigated',launch);
})();
