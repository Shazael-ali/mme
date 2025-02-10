<script setup lang="ts">
import { defineProps, ref} from 'vue';
import { onMounted } from 'vue';

const props = defineProps({
  imageUrls: {
    type: Array as () => string[],
    required: true
  }
});

const dots = document.querySelectorAll('.serv-dots');
const windowServ = document.querySelector('.window-serv') as HTMLElement;
let currentIndex = 0;

const checkMiddleDot = () => {
    const dots = document.getElementsByClassName('serv-dots');
    const windowServ = document.querySelector('.window-serv') as HTMLElement;
    if (!dots || !windowServ) return;
    
    const viewportHeight = window.innerHeight;

    Array.from(dots).forEach((dot, index) => {
      const dotPart = dot.getBoundingClientRect();
      const dotMiddle = dotPart.top + (dotPart.height / 2);
      const viewportMiddle = viewportHeight / 2;
  
      const threshold = 10;
      const isDotAligned = Math.abs(dotMiddle - viewportMiddle) <= threshold;

      if (isDotAligned && currentIndex !== index) {
        currentIndex = index;
        changeBackground(index);
      }
    });
};
function changeBackground(index) {
  windowServ.style.backgroundImage = `url(${props.imageUrls[index]})`;
  dots.forEach(dot => dot.classList.remove('active'));
  dots[index].classList.add('active');
}

dots.forEach((dot, index) => {
  dot.addEventListener('click', function () {
    currentIndex = index;
    changeBackground(currentIndex);
  });
});


onMounted(() => {
  window.addEventListener('scroll', checkMiddleDot);
  checkMiddleDot();
});

</script>