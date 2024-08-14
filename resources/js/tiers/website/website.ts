/**
 * website.ts Common Script File
 *
 * @project yii2
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, July 10, 2023 at 11:49 AM GMT+3
 *
 */

import "@scss/tiers/website/website.scss";
import "@/native";

(() => {

	function main()
	{
		//  const nav2 = document.getElementById('nav2');
		// const section1 = document.getElementById('section1');
		// const section2 = document.getElementById('section2');
		
		// const observer = new IntersectionObserver(handleIntersection, {
		//   root: null,
		//   threshold: 0.5,
		// });
		
		// observer.observe(section1!);
		// observer.observe(section2!);
		
		// document.addEventListener("DOMContentLoaded",function(){
		// 	const close = document.querySelector('.close-icon');
		// 	const overlay = document.querySelector('overlay');
		// 	const open = document.querySelector('icon-menu');
		// 	(nav2 as HTMLElement).addEventListener('click',function(){
		// 		(nav2 as HTMLElement).classList.add('active');
		// 	})
		// })



		// function handleIntersection(entry) {
	
		// 	if (entry.target.id === 'section1') {
			
		// 	  if (entry.isIntersecting) {
		// 		(nav2 as HTMLElement).style.transform = 'translateY(-2000px)';
		// 	  } else {
		// 		(nav2 as HTMLElement).style.transform = 'translateY(0)';
		// 	  }
		// 	} else if (entry.target.id === 'section2') {
		
		// 	  if (entry.isIntersecting) {
		// 		(nav2 as HTMLElement).style.transform = 'translateY(0)';
		// 	  } else {
		// 		(nav2 as HTMLElement).style.transform = 'translateY(-2000px)';
		// 	  }
		// 	}
		// }
	}

	document.addEventListener("readystatechange", async (event: any) => {
		if (event.target.readyState === 'complete') {
			// (await import("@/modules/theme"))?.initTheme?.()
			main()
		}
	})

})()
