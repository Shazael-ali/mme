<script setup lang="ts">
import { defineProps, onMounted, ref } from 'vue';

const props = defineProps({
  imageUrls: {
    type: Array as () => string[],
    required: true
  }
});
    const dots = document.querySelectorAll('.serv-dots');
    const window = document.querySelector('.window-serv') as HTMLElement;
    let currentIndex = 0;

    function changeBackground(index) {
        window.style.backgroundImage =`url(${props.imageUrls[index]})`;
        dots.forEach(dot => dot.classList.remove('active'));
        dots[index].classList.add('active');
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            currentIndex = index;
            changeBackground(currentIndex);
        });
    });
    

</script>