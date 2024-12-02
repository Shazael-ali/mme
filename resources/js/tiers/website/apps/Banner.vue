<script setup lang="ts">
import { defineProps, ref } from "vue";

const isImageLoaded = ref<Boolean>(false);

const props = defineProps({
    text1: { type: String, required: true },
    text2: { type: String, required: true },
    img: { type: String, required: true },
    lang: { type: String, required: true }
});

const isMobile = () => {
    if (screen.width <= 767) {
        return true;
    }
    else {
        return false;
    }
}

const formatDescription = (description: string | undefined) => {
  if (!description) return '';
  return description.replace(/\/nextline\//g, '<br>');
};

function imageLoaded() {
    setTimeout(() => {
        isImageLoaded.value = true
    }, 3000)
}
</script>

<template>
    <div class="aboutbanner-cont" id="section1" lang="{{ language() }}">
        <div class="aboutbanner">
            <div v-show="!isImageLoaded" class="card">
                <div class="card-image loading"></div>
            </div>
            <img v-show="isImageLoaded" @load="imageLoaded()" :src="props.img" class="backg-banner">
            <h1 class="aboutbanner-h1">
                <span class="first-part" v-html="formatDescription(props.text1)">
                </span>
                <br v-if="!isMobile">
                <span class="second-part" v-html="formatDescription(props.text2)">
                </span>
            </h1>
        </div>

        <div class="custom-shape-divider-bottom-1722925591">
            <svg v-if="props.lang === 'en'" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <path
                    d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                    class="shape-fill" fill="white">
                </path>
            </svg>
            <svg v-else data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none" class="ar-svg">
                <path
                    d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                    class="shape-fill" fill="white">
                </path>
            </svg>
        </div>
    </div>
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
    width: 100vw;
    border-radius: 0px;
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

.aboutbanner-cont {
    @media (max-width: 767px) {
        height: 195vw;
    }

    position: relative;
    height: 59vw;
    width: 100%;

    .aboutbanner {
        @media (max-width: 767px) {
            background-size: cover !important;
            padding-inline: 0px;
            padding-top: 81vw;
        }

        height: 100%;
        width: 100%;
        background-size: 100% 100% !important;
        background-position: center;
        padding-top: 18vw;
        position: relative;
        padding-inline: 5vw;

        .backg-banner {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: -1;

            @media (max-width: 767px) {
                left: 50%;
                transform: translateX(-50%);
                right: unset;
                width: auto;
            }

        }

        .aboutbanner-h1 {
            margin-bottom: 3vw;
            width: fit-content;
            z-index: 3;
            position: relative;
            display: flex;
            flex-direction: column;
            @media (max-width: 767px) {
                margin-inline: 24px;
            }
            .first-part {
                @media (max-width: 767px) {
                    display: block;
                    font-size: 22px;
                    width: 88%;
                    margin: auto;
                    margin-bottom: 0px;
                }
                color: #FFD500;
                text-align: left;
                font-weight: bold;
                font-size: 2vw;
                font-family: Museo700normal;
                margin-bottom: 2px;
                @include ar {
                    text-align: unset;
                }
            }

            .second-part {
                @media (max-width: 767px) {
                    display: block;
                    font-size: 22px;
                    width: 88%;
                    margin: auto;
                    margin-bottom: 28px;
                }

                color: white;
                font-weight: lighter;
                font-size: 2vw;
            }
        }
    }

    .custom-shape-divider-bottom-1722925591 {
        position: absolute;
        bottom: -1px;
        left: -50vw;
        width: 151vw;
        overflow: hidden;
        line-height: 0;

        svg {
            transform: rotateY(180deg);
        }

        .ar-svg {
            transform: rotateY(0) translate(32%);
        }
    }
}
</style>