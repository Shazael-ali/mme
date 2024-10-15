<script setup lang="ts">
import { defineProps, onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
  imag1: { type: String, required: true },
  imag2: { type: String, required: true },
  imag3: { type: String, required: true },
  imagphone1: { type: String, required: true },
  imagphone2: { type: String, required: true },
  imagphone3: { type: String, required: true },
  content:{type : Object , required : true}
});
//console.log(props.content)
const currentIndex = ref(0);
const animationPaused = ref(false);
const isPhoneScreen = ref(false);
const pauseTime = 5000;
const images = [props.imag1, props.imag2, props.imag3];
const phoneImages = [props.imagphone1, props.imagphone2, props.imagphone3];

let intervalId: number | undefined;
let heroSection: HTMLElement | null = null;
let dots: NodeListOf<HTMLButtonElement> | null = null;

onMounted(() => {
  heroSection = document.querySelector('.homebanner');
  dots = document.querySelectorAll('.dots button');
  isPhoneScreen.value = window.matchMedia('(max-width: 767px)').matches;

  updateBackground();
  startInterval();

  dots?.forEach((dot, index) => {
    dot.addEventListener('click', () => handleDotClick(index));
  });

  const mediaQuery = window.matchMedia('(max-width: 767px)');
  mediaQuery.addEventListener('change', handleMediaQueryChange);
});

onUnmounted(() => {
  clearInterval(intervalId);
  const mediaQuery = window.matchMedia('(max-width: 767px)');
  mediaQuery.removeEventListener('change', handleMediaQueryChange);
});

function changeBackgroundPhone(index: number) {
  if (!heroSection) return;
  heroSection.style.background = `linear-gradient(90deg, rgba(0,0,0,0.5242471988795518) 100%, rgba(0,212,255,1) 100%) , url(${phoneImages[index]})`;
  updateDots(index);
}

function changeBackgroundDesktop(index: number) {
  if (!heroSection) return;
  heroSection.style.background = `url(${images[index]})`;
  updateDots(index);
}

function updateBackground() {
  if (isPhoneScreen.value) {
    changeBackgroundPhone(currentIndex.value);
  } else {
    changeBackgroundDesktop(currentIndex.value);
  }
}

function updateDots(index: number) {
  dots?.forEach((dot, i) => {
    dot.classList.toggle('active', i === index);
  });
}

function nextSlide() {
  currentIndex.value = (currentIndex.value + 1) % (isPhoneScreen.value ? phoneImages.length : images.length);
  updateBackground();
}

function startInterval() {
  clearInterval(intervalId);
  intervalId = setInterval(nextSlide, pauseTime);
}

function handleDotClick(index: number) {
  currentIndex.value = index;
  updateBackground();
  clearInterval(intervalId);
  animationPaused.value = true;

  setTimeout(() => {
    animationPaused.value = false;
    startInterval();
  }, pauseTime);
}

function handleMediaQueryChange(event: MediaQueryListEvent) {
  isPhoneScreen.value = event.matches;
  currentIndex.value = 0;
  updateBackground();
}
</script>
<style lang="scss">

</style>