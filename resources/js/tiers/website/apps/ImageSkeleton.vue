<script setup lang="ts">
import { defineProps, ref } from "vue";

const isImageLoaded = ref<Boolean>(false);

const props = defineProps({
    src: { type: String, required: true },
    class: { type: String, required: false},
    id: { type: String,reqiuered: false },
    alt: { type: String, required: false },
    wrapperStyle: { type: Object, required: false},
    loaderStyle: { type: Object, required: false}
});

function imageLoaded() {
    isImageLoaded.value = true;
}
</script>
<template>
    <div v-show="!isImageLoaded" class="card" :class="$props.class" :style="$props.wrapperStyle">
        <div class="card-image loading" :style="$props.loaderStyle"></div>
    </div>
    <img v-show="isImageLoaded" @load="imageLoaded()" :src="props.src" :class="$props.class">
</template>
<style scoped lang="scss">
@import "@scss/bootstrap";
.card {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 100%;
}

.card-image.loading {
    height: 100%;
    width: 100%;
   // border-radius: 0px;
}

.loading {
    position: relative;
    background-color: #8d8d8d;
    overflow: hidden;
}

.loading::after {
    display: block;
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    animation: loading 4s linear 0.5s infinite; 
    background: linear-gradient(90deg, transparent, #514f4f, transparent);
    bottom: 0;
    left: 0;
    right: 0;
    top: 0;
    transform: translate(-100%);
    z-index: 0;
}

@keyframes loading {
    0% {
        transform: translateX(-100%);
    }

    60% {
        transform: translateX(100%);
    }

    100% {
        transform: translateX(100%);
    }
}
</style>