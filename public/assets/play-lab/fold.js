import {fitCanvas,clamp,poly,project,rx,ry,add,pointInPoly} from './puzzle-math.js';
const game=ASAH.game('fold'),canvas=document.getElementById('stage'),msg=document.getElementById('hintText');
const names=['NORTH','SOUTH','EAST','WEST','LID'];const colours=['#ffdf27','#e94a47','#2679fa','#38d683','#f4faff','#ff8c24'];
const levels=[{name:'Flat Pack',angles:[0,0,0,0,0]},{name:'Halfway Home',angles:[30,0,60,0,30]},{name:'Wrong Way',angles:[-30,60,-30,90,0]},{name:'Precision Run',angles:[0,0,0,0,0]}];
let level=0,angles=levels[0].angles.slice(),orbit=[-.66,.48],drag=null,polygons=[],history=[],solved=false,hover=-1;
const squares={center:[[-.5,-.5],[.5,-.5],[.5,.5],[-.5,.5]],north:[[-.5,-1],[.5,-1],[.5,0],[-.5,0]],south:[[-.5,0],[.5,0],[.5,1],[-.5,1]],east:[[0,-.5],[1,-.5],[1,.5],[0,.5]],west:[[-1,-.5],[0,-.5],[0,.5],[-1,.5]],lid:[[-.5,-1],[.5,-1],[.5,0],[-.5,0]]};
const rad=n=>n*Math.PI/180;
function shape(){const a=angles.map(rad);const conv=(p,which)=>{let v=[p[0],p[1],0];switch(which){case 0:v=add(rx(v,-a[0]),[0,-.5,0]);break;case 1:v=add(rx(v,a[1]),[0,.5,0]);break;case 2:v=add(ry(v,-a[2]),[.5,0,0]);break;case 3:v=add(ry(v,a[3]),[-.5,0,0]);break;case 4:v=add(rx(v,-a[4]),[0,-1,0]);v=add(rx(v,-a[0]),[0,-.5,0]);break;}return v};return[
 {id:-1,label:'CENTER',pts:squares.center.map(p=>[...p,0]),colour:colours[1]},
 {id:0,label:'NORTH',pts:squares.north.map(p=>conv(p,0)),colour:colours[0]},
 {id:1,label:'SOUTH',pts:squares.south.map(p=>conv(p,1)),colour:colours[2]},
 {id:2,label:'EAST',pts:squares.east.map(p=>conv(p,2)),colour:colours[3]},
 {id:3,label:'WEST',pts:squares.west.map(p=>conv(p,3)),colour:colours[4]},
 {id:4,label:'LID',pts:squares.lid.map(p=>conv(p,4)),colour:colours[5]}
]}
function render(){const {ctx,w,h}=fitCanvas(canvas);ctx.clearRect(0,0,w,h);const scale=Math.min((w-70)/4.2,(h-55)/4.6,170);const centerX=w*.5,centerY=h*.53;
 // The flat net is a real hinged surface; each panel transforms around its shared edge.
 const parts=shape().map(part=>({...part,screen:part.pts.map(p=>project(p,w,h,scale,orbit[0],orbit[1])),depth:part.pts.reduce((s,p)=>s+project(p,w,h,scale,orbit[0],orbit[1])[2],0)/4})).sort((a,b)=>a.depth-b.depth);
 polygons=parts;ctx.save();const halo=ctx.createRadialGradient(centerX,centerY,8,centerX,centerY,scale*2.3);halo.addColorStop(0,'#3158c33b');halo.addColorStop(1,'transparent');ctx.fillStyle=halo;ctx.fillRect(0,0,w,h);ctx.restore();
 // Floor / fold guide
 ctx.strokeStyle='#ffffff16';ctx.lineWidth=1;ctx.beginPath();ctx.ellipse(centerX,centerY+scale*.55,scale*2,scale*.8,0,0,Math.PI*2);ctx.stroke();
 for(const p of parts){const v=p.screen;ctx.save();ctx.shadowColor=p.colour+'80';ctx.shadowBlur=hover===p.id?32:15;const g=ctx.createLinearGradient(v[0][0],v[0][1],v[2][0],v[2][1]);g.addColorStop(0,p.colour);g.addColorStop(1,'#11294c');ctx.fillStyle=g;poly(ctx,v);ctx.fill();ctx.shadowBlur=0;ctx.strokeStyle=hover===p.id?'#fff':p.id<0?'#ffffffee':'#cbeaffbe';ctx.lineWidth=hover===p.id?3:1.7;ctx.stroke();ctx.strokeStyle='#ffffff46';ctx.lineWidth=1;ctx.beginPath();ctx.moveTo(v[0][0],v[0][1]);ctx.lineTo(v[2][0],v[2][1]);ctx.stroke();let cx=v.reduce((s,x)=>s+x[0],0)/4,cy=v.reduce((s,x)=>s+x[1],0)/4;ctx.font='900 '+Math.max(10,Math.min(14,scale*.14))+'px system-ui';ctx.textAlign='center';ctx.fillStyle=p.id===3?'#07172d':'#f9fcff';ctx.shadowColor='#000';ctx.shadowBlur=5;ctx.fillText(p.id<0?'CORE':names[p.id].slice(0,1),cx,cy+5);ctx.restore()}
 document.getElementById('folded').textContent=angles.filter(a=>a===90).length+' / 5';document.getElementById('angles').textContent=angles.map(a=>a+'°').join(' / ');document.querySelectorAll('[data-angle]').forEach((el,i)=>{el.textContent=angles[i]+'°';el.closest('button')?.classList.toggle('is-active',angles[i]===90)});
 }
function winCheck(){if(angles.every(x=>x===90)&&!game.state().won){setTimeout(()=>{if(angles.every(x=>x===90))game.win('Six faces, twelve edges, one perfect solid. Every crease matters.')},400)}}
function fold(id,dir=1){if(id<0||id>=5||game.state().won)return;const next=clamp(angles[id]+dir*30,-90,90);if(next===angles[id])return;history.push({id,prev:angles[id]});angles[id]=next;game.move();ASAH.sound(350+(id*75),.09,'triangle');render();winCheck()}
function configure(i){level=i;angles=levels[i].angles.slice();orbit=[-.66,.48];drag=null;hover=-1;history=[];game.reset(i);document.getElementById('current').textContent=(i+1)+' / '+levels.length;document.getElementById('chapter').textContent=levels[i].name;document.querySelectorAll('[data-l]').forEach(b=>b.classList.toggle('is-active',+b.dataset.l===i));msg.textContent='Tap any coloured panel to fold it 30°. Right-click or hold Shift to unfold. Drag the background to orbit.';render()}
function locate(e){const r=canvas.getBoundingClientRect(),x=e.clientX-r.left,y=e.clientY-r.top;return [...polygons].reverse().find(p=>p.id>=0&&pointInPoly([x,y],p.screen))?.id??-1}
canvas.addEventListener('pointerdown',e=>{drag={x:e.clientX,y:e.clientY,lastX:e.clientX,lastY:e.clientY,moved:false,button:e.button,shift:e.shiftKey};canvas.setPointerCapture(e.pointerId)});
canvas.addEventListener('pointermove',e=>{if(!drag){const id=locate(e);if(id!==hover){hover=id;render()}return}const dx=e.clientX-drag.lastX,dy=e.clientY-drag.lastY;if(Math.hypot(e.clientX-drag.x,e.clientY-drag.y)>9)drag.moved=true;if(drag.moved){orbit[0]+=dx*.007;orbit[1]=clamp(orbit[1]+dy*.006,-1.35,1.35);render()}drag.lastX=e.clientX;drag.lastY=e.clientY});
canvas.addEventListener('pointerup',e=>{if(!drag)return;const d=drag;drag=null;if(!d.moved){const id=locate(e);if(id>=0)fold(id,(d.button===2||d.shift)?-1:1)}});canvas.addEventListener('pointercancel',()=>drag=null);canvas.addEventListener('contextmenu',e=>e.preventDefault());
document.getElementById('foldButtons').addEventListener('click',e=>{const b=e.target.closest('[data-fold]');if(b)fold(+b.dataset.fold,e.shiftKey?-1:1)});
document.getElementById('hintBtn').onclick=()=>{game.hint();const i=angles.findIndex(a=>a!==90);if(i<0)return;hover=i;msg.textContent=`Try the ${names[i].toLowerCase()} panel. Every side rises towards the same closed cube.`;render();setTimeout(()=>{hover=-1;render()},1800)};
document.getElementById('undoBtn').onclick=()=>{const s=history.pop();if(!s)return;angles[s.id]=s.prev;game.move();render()};document.getElementById('resetBtn').onclick=()=>configure(level);document.getElementById('nextBtn').onclick=()=>configure((level+1)%levels.length);document.getElementById('levelButtons').addEventListener('click',e=>{const b=e.target.closest('[data-l]');if(b)configure(+b.dataset.l)});window.addEventListener('resize',render);
window.addEventListener('keydown',e=>{if(e.target.closest('input,textarea,button'))return;if(/^[1-5]$/.test(e.key))fold(+e.key-1,e.shiftKey?-1:1);if(e.key==='z'&&(e.ctrlKey||e.metaKey)){e.preventDefault();document.getElementById('undoBtn').click()}});
window.__asahFold={getState:()=>({level,angles:[...angles],won:game.state().won}),fold,configure,shape};configure(0);
