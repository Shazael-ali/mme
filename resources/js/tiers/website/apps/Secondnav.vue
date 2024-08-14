<script>
const nav1 = document.getElementById('nav1');
const nav2 = document.getElementById('nav2');
const section1 = document.getElementById('section1');
const section2 = document.getElementById('section2');

const observer = new IntersectionObserver(handleIntersection, {
  root: null,
  threshold: 0.5,
});

observer.observe(section1);
observer.observe(section2);

function handleIntersection(entries) {
 
  entries.forEach((entry) => {
    if (entry.target.id === 'section1') {
      if (entry.isIntersecting) {
        nav2.style.transform = 'translateY(-2000px)';
		nav2.style.height="0px"; 
      } else {
        nav2.style.transform = 'translateY(0)';
		nav2.style.height="95px"; 
      }
    } else if (entry.target.id === 'section2') {
   
      if (entry.isIntersecting) {
		
        nav2.style.transform = 'translateY(0)';
		nav2.style.height="95px";
      } else {
		
       
      }
    }
  });
}
</script>