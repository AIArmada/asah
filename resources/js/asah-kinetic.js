/* ASAH kinetic identity. An optional, isolated visual interaction layer.
 * Runs once per live document; reinitialises correctly after Livewire navigation.
 * No global game controls, no external dependencies. */
(() => {
  'use strict';
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  const registry = new WeakMap();
  const throttle = (fn) => {
    let pending = false, next = null;
    return (...args) => {next=args;if(pending)return;pending=true;
      requestAnimationFrame(()=>{pending=false;fn(...next);});};
  };
  const bindTilts = root => {
    const targets = root.querySelectorAll('[data-asah-tilt]');
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    targets.forEach(node => {
      if (node.dataset.asahTiltReady) return;
      node.dataset.asahTiltReady = '1';
      if (reduce.matches || !finePointer) return;
      const move = throttle((point) => {
        let x = 0, y = 0;
        if (point && node.isConnected) {
          const rect = node.getBoundingClientRect();
          if (rect.width > 0 && rect.height > 0) {
            x = Math.max(-1, Math.min(1, (point.x - rect.left) / rect.width * 2 - 1));
            y = Math.max(-1, Math.min(1, (point.y - rect.top) / rect.height * 2 - 1));
          }
        }
        if (!node.isConnected) return;
        node.style.setProperty('--asah-pointer-x', x.toFixed(3));
        node.style.setProperty('--asah-pointer-y', y.toFixed(3));
        node.style.setProperty('--asah-rotate-x',(-y*4).toFixed(2)+'deg');
        node.style.setProperty('--asah-rotate-y',(x*5).toFixed(2)+'deg');
        node.style.setProperty('--asah-shift-x',(x*9).toFixed(2)+'px');
        node.style.setProperty('--asah-shift-y',(y*7).toFixed(2)+'px');
        node.style.setProperty('--asah-shift-nx',(-x*9).toFixed(2)+'px');
        node.style.setProperty('--asah-shift-ny',(-y*7).toFixed(2)+'px');
      });
      node.addEventListener('pointermove', ev => move({ x: ev.clientX, y: ev.clientY }), { passive: true });
      node.addEventListener('pointerleave', () => move(null));
    });
  };
  const attachForge = stage => {
    if (registry.has(stage)) return;
    const section=stage.closest('.as-forge-section');
    if (!section) return;
    const align=section.querySelector('[data-forge-align]');
    const scatter=section.querySelector('[data-forge-scatter]');
    const status=section.querySelector('[data-forge-status]');
    if (!align || !scatter || !status) return;
    const setAligned = value => {
      stage.dataset.state=value?'aligned':'scattered';
      // Motion timeline listens to the state; native CSS remains the fallback.
      stage.dispatchEvent(new CustomEvent('asah:forge-state', { detail: { aligned: value } }));
      align.textContent=value?'↶ Watch it again':'✦ Bring it together';
      status.textContent=value
        ? 'The fragments have found their form. Ready to look again?'
        : 'Watch scattered possibilities become one clear idea.';
    };
    align.addEventListener('click',()=>setAligned(stage.dataset.state!=='aligned'));
    scatter.addEventListener('click',()=>setAligned(false));
    setAligned(false);
    registry.set(stage,{setAligned});
    if (reduce.matches) stage.classList.add('as-forge-visual--reduced');
  };
  const init =()=>{
    bindTilts(document);
    document.querySelectorAll('[data-asah-forge]').forEach(attachForge);
  };
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});
  else init();
  document.addEventListener('livewire:navigated',init);
})();
