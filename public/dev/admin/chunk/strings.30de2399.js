const h=(t,e)=>(t=Math.ceil(t),e=Math.floor(e),Math.floor(Math.random()*(e-t+1)+t)),d=(t="id")=>`${t}-${h(1e3,9999)}-${h(1e5,999999)}-${h(1e3,9999)}-${h(1e6,9999999)}-${h(1e3,9999)}-${h(1e7,99999999)}`;function B(t){return t.replace(/^./,t[0].toUpperCase())}function x(t,e=!1){if(typeof t>"u"||t===null)return"";var n=e||typeof e>"u"?"<br />":"<br>";return(t+"").replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g,"$1"+n+"$2")}function M(t,e=2){if(t===0)return"0 Bytes";const n=1024,l=e<0?0:e,s=["Bytes","KB","MB","GB","TB","PB","EB","ZB","YB"],r=Math.floor(Math.log(t)/Math.log(n));return parseFloat((t/Math.pow(n,r)).toFixed(l))+" "+s[r]}const y=()=>'<span class="text-muted" style="user-select: none;">N/A</span>';function v(t){const{path:e,size:n,viewBox:l,attrs:s,color:r}={size:24,viewBox:"0 0 24 24",attrs:{},...t??{}},a=Object.keys(s).map(o=>`${o}="${s[o]}"`).join(" ");return Object.hasOwn(s,"style")&&s.style.includes("--r")&&(s.style+="transform: rotate(var(--r, 0deg)) scale(var(--sx, 1), var(--sy, 1));"),`
	<svg
		width="${n}"
		height="${n}"
		viewBox="${l}"
		class="${`${r?"text":"default"}-${r??"color"}`}"
		${a}
	>
		<path d="${e}" style="fill: currentColor" />
	</svg>
	`}const I=t=>{if(/^rgba/.test(t)){const e=t.replace(/^rgba?\(|\s+|\)$/g,"").split(",");let n=`#${((1<<24)+(parseInt(e[0],10)<<16)+(parseInt(e[1],10)<<8)+parseInt(e[2],10)).toString(16).slice(1)}`;if(e[4]){const s=(Math.round(255)+65536).toString(16).substr(-2).toUpperCase();n+=s}return n}return t},m=t=>{const e=s=>{const r={hex:s};let a=r.hex.substring(1),o=parseInt(a.substring(0,2),16)/255,i=parseInt(a.substring(2,4),16)/255,c=parseInt(a.substring(4,6),16)/255,f=Math.max.apply(Math,[o,i,c]),u=Math.min.apply(Math,[o,i,c]),b=f-u,p=0,g=f,$=0;return g>0&&($=b/g,$>0&&(o==f?(p=60*((i-u-(c-u))/b),p<0&&(p+=360)):i==f?p=120+60*((c-u-(o-u))/b):c==f&&(p=240+60*((o-u-(i-u))/b)))),r.chroma=b,r.hue=p,r.sat=$,r.val=g,r.luma=.3*o+.59*i+.11*c,r.red=parseInt(a.substring(0,2),16),r.green=parseInt(a.substring(2,4),16),r.blue=parseInt(a.substring(4,6),16),r},n=s=>s.sort(function(r,a){return r.luma-a.luma}),l=[];return t.forEach(s=>{l.push(e(s))}),n(l)};export{y as a,d as b,h as c,M as f,v as i,x as n,I as r,m as s,B as u};
//# sourceMappingURL=strings.30de2399.js.map
