/* ASAH kinetic identity. An optional, isolated visual interaction layer.
 * Runs once per live document; reinitialises correctly after Livewire navigation.
 * No global game controls, no external dependencies. */
(() => {
  'use strict';
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  const random = (min,max) => Math.round(min + Math.random() * (max - min));
  const pos = [
    {x:-120,y:-94,r:-38},{x:126,y:-86,r:36},{x:-147,y:68,r:23},
    {x:120,y:95,r:-19},{x:15,y:-138,r:52},{x:-6,y:147,r:-44}
  ];
  const registry = new WeakMap();
  const throttle = (fn) => {
    let pending = false, next = null;
    return (...args) => {next=args;if(pending)return;pending=true;
      requestAnimationFrame(()=>{pending=false;fn(...next);});};
  };
  const bindTilts = root => {
    const targets = root.querySelectorAll('[data-asah-tilt]');
    targets.forEach(node => {
      if (node.dataset.asahTiltReady) return;
      node.dataset.asahTiltReady = '1';
      if (reduce.matches || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
      const move = throttle((x,y) => {
        node.style.setProperty('--asah-pointer-x', x.toFixed(3));
        node.style.setProperty('--asah-pointer-y', y.toFixed(3));
        node.style.setProperty('--asah-rotate-x',(-y*4).toFixed(2)+'deg');
        node.style.setProperty('--asah-rotate-y',(x*5).toFixed(2)+'deg');
        node.style.setProperty('--asah-shift-x',(x*9).toFixed(2)+'px');
        node.style.setProperty('--asah-shift-y',(y*7).toFixed(2)+'px');
        node.style.setProperty('--asah-shift-nx',(-x*9).toFixed(2)+'px');
        node.style.setProperty('--asah-shift-ny',(-y*7).toFixed(2)+'px');
      });
      node.addEventListener('pointermove',ev=>{
        const rect=node.getBoundingClientRect();
        const x=Math.max(-1,Math.min(1,(ev.clientX-rect.left)/rect.width*2-1));
        const y=Math.max(-1,Math.min(1,(ev.clientY-rect.top)/rect.height*2-1));
        move(x,y);
      },{passive:true});
      node.addEventListener('pointerleave',()=>{
        node.style.setProperty('--asah-pointer-x',0);
        node.style.setProperty('--asah-pointer-y',0);
        node.style.setProperty('--asah-rotate-x','0deg');
        node.style.setProperty('--asah-rotate-y','0deg');
        node.style.setProperty('--asah-shift-x','0px');
        node.style.setProperty('--asah-shift-y','0px');
        node.style.setProperty('--asah-shift-nx','0px');
        node.style.setProperty('--asah-shift-ny','0px');
      });
    });
  };
  const attachForge = stage => {
    if(registry.has(stage))return;
    const section=stage.closest('.as-forge-section');
    if(!section)return;
    const pieces=[...stage.querySelectorAll('.as-forge-visual__piece')];
    const align=section.querySelector('[data-forge-align]');
    const scatter=section.querySelector('[data-forge-scatter]');
    const status=section.querySelector('[data-forge-status]');
    let position=0, aligned=false, round=0;
    const scatterPieces=()=>{
      aligned=false;
      stage.dataset.state='scattered';
      pieces.forEach((piece,i)=>{
        const p=pos[(i+round)%pos.length];
        const jitter=round?random(-31,31):0;
        const scale=Math.min(1,Math.max(.58,stage.clientWidth/520));
        piece.style.setProperty('--scatter-x',Math.round((p.x+jitter)*scale)+'px');
        piece.style.setProperty('--scatter-y',Math.round((p.y+random(-18,18))*scale)+'px');
        piece.style.setProperty('--scatter-r',p.r+random(-10,10)+'deg');
      });
      status.textContent='An unfamiliar arrangement. See what happens when it comes together.';
      align.textContent='✦ Bring it together';
    };
    const finish=()=>{
      aligned=true;
      stage.dataset.state='aligned';
      status.textContent='A little alignment. A sharper perspective.';
      align.textContent='✦ Aligned';
    };
    align.addEventListener('click',()=>{
      if(aligned){round+=1;scatterPieces();}else finish();
    });
    scatter.addEventListener('click',()=>{round+=1;scatterPieces();});
    scatterPieces();
    registry.set(stage,{scatterPieces,finish});
    if(reduce.matches){stage.classList.add('as-forge-visual--reduced');}
  };
  const init =()=>{
    bindTilts(document);
    document.querySelectorAll('[data-asah-forge]').forEach(attachForge);
  };
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});
  else init();
  document.addEventListener('livewire:navigated',init);
})();
