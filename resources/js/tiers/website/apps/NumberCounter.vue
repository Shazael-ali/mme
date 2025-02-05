<script setup lang="ts">
import { defineProps, ref, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    nb: {
        type: String,
        required: true
    }
});

const number = ref<number>(0);
const isAnimating = ref(false);

function splitString(str: string) {
    if (!str) return { num: "0", unit: "" };

    let unit = "";
    let num = "";

    for (let i = 0; i < str.length; i++) {
        if (!isNaN(parseInt(str[i])) || str[i] === '.')
            num += str[i];
        else
            unit += str[i];
    }

    return {
        num: num,
        unit: unit,
    }
}

function numberAnimated(targetNb: number, duration: number): ReturnType<typeof setInterval> {
    if (!targetNb || isAnimating.value) return 0;

    isAnimating.value = true;
    const steps = 60;
    const oneStepDuration = duration / steps;
    let currentNumber = 0;
    const increment = targetNb / steps;

    return setInterval(() => {
        currentNumber += increment;
        number.value = Math.min(Math.round(currentNumber), targetNb);

        if (currentNumber >= targetNb) {
            if (animationInterval) {
                clearInterval(animationInterval);
                animationInterval = null;
            }
            isAnimating.value = false;
        }
    }, oneStepDuration);
}

let animationInterval: ReturnType<typeof setInterval> | null = null;
let scrollHandler: (() => void) | null = null;

onMounted(() => {
    scrollHandler = () => {
        const element = document.getElementById('planted-section');
        if (element && element.getBoundingClientRect().top < window.innerHeight / 2) {
            const parsedNumber = parseInt(splitString(props.nb).num);
            const interval = numberAnimated(parsedNumber, 4000);
            if (interval) {
                animationInterval = interval;
            }
            if (scrollHandler) {
                window.removeEventListener('scroll', scrollHandler);
                scrollHandler = null;
            }
        }
    };

    window.addEventListener('scroll', scrollHandler);
    scrollHandler();
});

onBeforeUnmount(() => {
    if (animationInterval) {
        clearInterval(animationInterval);
        animationInterval = null;
    }
    if (scrollHandler) {
        window.removeEventListener('scroll', scrollHandler);
        scrollHandler = null;
    }
});
</script>

<template>
    <div class="col-h">
        {{ number }}
        {{ splitString(nb).unit }}
    </div>
</template>

<style scoped lang="scss">
.planted-nb {
    @media (max-width: 767px) {
        font-size: 6.8vw;
        text-align: center !important;
    }
    text-align: center;
    margin-top: 1vw;
    color: #ffd500;
    font-weight: bold;
    font-size: 1.8vw;
}

</style>