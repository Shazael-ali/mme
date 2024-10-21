import{r as p}from"./numbers.f1234f26.js";const x=(e="id")=>`${e}-${p(1e3,9999)}-${p(1e5,999999)}-${p(1e3,9999)}-${p(1e6,9999999)}-${p(1e3,9999)}-${p(1e7,99999999)}`;function m(e,s=!1){if(typeof e>"u"||e===null)return"";var a=s||typeof s>"u"?"<br />":"<br>";return(e+"").replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g,"$1"+a+"$2")}function v(e){const{path:s,size:a,viewBox:b,attrs:r,color:t}={size:24,viewBox:"0 0 24 24",attrs:{},...e??{}},n=Object.keys(r).map(o=>`${o}="${r[o]}"`).join(" ");return Object.hasOwn(r,"style")&&r.style.includes("--r")&&(r.style+="transform: rotate(var(--r, 0deg)) scale(var(--sx, 1), var(--sy, 1));"),`
	<svg
		width="${a}"
		height="${a}"
		viewBox="${b}"
		class="${`${t?"text":"default"}-${t??"color"}`}"
		${n}
	>
		<path d="${s}" style="fill: currentColor" />
	</svg>
	`}const y=e=>{if(/^rgba/.test(e)){const s=e.replace(/^rgba?\(|\s+|\)$/g,"").split(",");let a=`#${((1<<24)+(parseInt(s[0],10)<<16)+(parseInt(s[1],10)<<8)+parseInt(s[2],10)).toString(16).slice(1)}`;if(s[4]){const r=(Math.round(255)+65536).toString(16).substr(-2).toUpperCase();a+=r}return a}return e},I=e=>{const s=r=>{const t={hex:r};let n=t.hex.substring(1),o=parseInt(n.substring(0,2),16)/255,i=parseInt(n.substring(2,4),16)/255,u=parseInt(n.substring(4,6),16)/255,h=Math.max.apply(Math,[o,i,u]),l=Math.min.apply(Math,[o,i,u]),f=h-l,c=0,g=h,$=0;return g>0&&($=f/g,$>0&&(o==h?(c=60*((i-l-(u-l))/f),c<0&&(c+=360)):i==h?c=120+60*((u-l-(o-l))/f):u==h&&(c=240+60*((o-l-(i-l))/f)))),t.chroma=f,t.hue=c,t.sat=$,t.val=g,t.luma=.3*o+.59*i+.11*u,t.red=parseInt(n.substring(0,2),16),t.green=parseInt(n.substring(2,4),16),t.blue=parseInt(n.substring(4,6),16),t},a=r=>r.sort(function(t,n){return t.luma-n.luma}),b=[];return e.forEach(r=>{b.push(s(r))}),a(b)};export{x as a,v as i,m as n,y as r,I as s};
//# sourceMappingURL=strings.61d55b75.js.map
