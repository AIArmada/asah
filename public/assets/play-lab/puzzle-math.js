// Tiny dependency-free vector math for genuine 3D transformations of puzzle surfaces.
export const TAU=Math.PI*2;
export const clamp=(x,min,max)=>Math.max(min,Math.min(max,x));
export const add=(a,b)=>[a[0]+b[0],a[1]+b[1],a[2]+b[2]];
export const mul=(v,s)=>[v[0]*s,v[1]*s,v[2]*s];
export const rx=(v,a)=>[v[0],v[1]*Math.cos(a)-v[2]*Math.sin(a),v[1]*Math.sin(a)+v[2]*Math.cos(a)];
export const ry=(v,a)=>[v[0]*Math.cos(a)+v[2]*Math.sin(a),v[1],-v[0]*Math.sin(a)+v[2]*Math.cos(a)];
export const rz=(v,a)=>[v[0]*Math.cos(a)-v[1]*Math.sin(a),v[0]*Math.sin(a)+v[1]*Math.cos(a),v[2]];
export const project=(v,w,h,scale=120,yaw=-.55,pitch=.4)=>{const p=rx(ry(v,yaw),pitch);return [w/2+p[0]*scale,h/2-p[1]*scale,p[2]]};
export const poly=(ctx,points)=>{ctx.beginPath();points.forEach((p,i)=>i?ctx.lineTo(p[0],p[1]):ctx.moveTo(p[0],p[1]));ctx.closePath()};
export const pointInPoly=(point,vertices)=>{let inside=false;for(let i=0,j=vertices.length-1;i<vertices.length;j=i++){const a=vertices[i],b=vertices[j];if(((a[1]>point[1])!==(b[1]>point[1]))&&(point[0]<(b[0]-a[0])*(point[1]-a[1])/(b[1]-a[1])+a[0]))inside=!inside}return inside};
export const fitCanvas=(canvas)=>{const rect=canvas.getBoundingClientRect(),dpr=Math.min(devicePixelRatio||1,2);canvas.width=Math.round(rect.width*dpr);canvas.height=Math.round(rect.height*dpr);const ctx=canvas.getContext('2d');ctx.setTransform(dpr,0,0,dpr,0,0);return{ctx,w:rect.width,h:rect.height}};
