<script setup lang="ts">
import { translate } from "@/lib/metadata";
import { onMounted, ref } from 'vue';

const props = defineProps({
    about_h1: { type: String, required: true },
    about_text: { type: String, required: true },
    about_image: { type: String, required: true },
    about_h2: { type: String, required: true },
});

const isInMiddle = ref(false);

const sectionAnimation = () => {
    const card1 = document.getElementById('card1');
    const card2 = document.getElementById('card2');
    card1?.classList.add('active');
    card2?.classList.add('active');
    const text = document.getElementById('home-about');
    text?.classList.add('active');
    
}

const navigateToAbout = () => {
    window.location.href = '/about-us';
};

const formatDescription = (description: string | undefined) => {
    if (!description) return '';
    return description.replace(/\/nextline\//g, '<br>');
};

const checkIfInMiddle = () => {
    const section = document.getElementById('home-about-row');
    if (!section) return;

    const viewportHeight = window.innerHeight;
    const sectionRect = section.getBoundingClientRect();

    const viewportMiddle = viewportHeight / 2;
    const sectionMiddle = sectionRect.top + (sectionRect.height / 2);

    const range = 200;
    const isMiddleAligned = Math.abs(sectionMiddle - viewportMiddle) < range;

    if (isMiddleAligned && !isInMiddle.value) {
        isInMiddle.value = true;
        sectionAnimation();
        window.removeEventListener('scroll', checkIfInMiddle);
    }
};
onMounted(() => {
    window.addEventListener('scroll', checkIfInMiddle);
    if (!isInMiddle.value) {
        setInterval(checkIfInMiddle, 100);
    }
});
</script>
<template>
    <div class="homeabout-cont" id="section2" lang="{{ language() }}">
        <div class="homeabout-row row" id="home-about-row">
            <div class="homeabout-desc col-md-6 col-12" id="home-about">
                <h1 class="desc-h1" v-html="formatDescription(props.about_h1)">
                </h1>
                <p class="desc-p" v-html="formatDescription(props.about_text)">
                </p>
                <button class="desc-btn" @click="navigateToAbout">
                    {{ translate("More About Us") }}
                </button>
            </div>
            <div class="homeabout-pic col-6">
                <div class="pic-card1" id="card1">
                </div>
                <div class="pic-card2" id="card2" :style="{ backgroundImage: `url(${props.about_image})` }">
                </div>
                <h1 class="h1-card2" id="card-text" v-html="formatDescription(props.about_h2)"></h1>
            </div>
        </div>
    </div>
</template>
<style scoped lang="scss">
// @keyframes typing {
//     from { width: 0; }
//     to { width: 100%; }
// }

// @keyframes blink-caret {
//     from, to { border-color: transparent; }
//     50% { border-color: white; }
// }

.homeabout-cont {
    @media (max-width: 767px) {
        height: fit-content;
        margin-bottom: 100px;
        min-height: unset;
        position: unset;
    }

    position: relative;
    height: 37vw;
    min-height: 580px;
    padding-inline: 7vw;

    .homeabout-row {
        @media (max-width: 767px) {
            width: 85%;
            right: 0;
            left: 0;
            margin-inline: 0;
            top: 0;
            margin: auto;
            text-align: justify;
            position: unset;
        }

        position: absolute;
        top: -7vw;

        .homeabout-desc {
            transform: translateX(-100%);
            opacity: 0;
            @media (max-width: 767px) {
                padding: 0px;
                margin-top: 8vw;
            }
            &.active{
                transition: transform 1s ease-in-out, opacity 0.7s ease-in-out;
                transform: translateX(0);
                opacity: 1;
            }
            .desc-h1 {
                @media (max-width: 767px) {
                    text-align: center;
                    font-size: 5vw;
                    margin-bottom: 5vw;
                }

                font-size: clamp(19px, 1.9vw, 46px);
                font-weight: bolder;
                margin-bottom: 1.8vw;
                font-family: Museo500normal;
            }

            .desc-p {
                @media (max-width: 767px) {
                    padding-right: 0px;
                    text-align: center;
                    padding-left: 0px;
                }

                font-size: clamp(16px, 1.1vw, 31px);
                margin-bottom: 3vw;
                padding-right: 11vw;
            }

            .desc-btn {
                background-color: #FFD500;
                border: 0px;
                width: 13vw;
                height: 3vw;
                border-radius: 5px;
                font-family: Museo300normal;
                font-size: clamp(14px, 1vw, 28px);
                color: black !important;
                position: relative;
                &:hover{
                    border: 2px solid #ffd500;
                    background-color: #fff;
                }
                @media (max-width : 991px) {
                    width: fit-content;
                    height: fit-content;
                }
                @media (max-width: 767px) {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    margin: auto;
                    width: 40vw;
                    height: 11vw;
                    font-size: 16px;
                }
                a {
                    text-decoration: none;
                    position: absolute;
                    width: 100%;
                    height: 100%;
                    top: 0;
                    bottom: 0;
                    right: 0;
                    left: 0;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: black !important;
                }
            }
        }

        .homeabout-pic {
            @media (max-width: 767px) {
                display: none;
            }
            position: relative;
            .pic-card1 {
                background-color: #ffd500;
                width: 32vw;
                height: 34.5vw;
                border-radius: 26px;
                transform-origin: bottom right;
                position: absolute;
                top: -5vw;
                left: 1vw;
                transition: transform 1.5s ease-in-out, height 1.1s ease-out;

                &.active {
                    height: 36vw;
                    transform: rotate(-5deg);
                    top: -6vw;
                }
            }
            .pic-card2 {
                position: absolute;
                width: 32vw;
                height: 35vw;
                border-radius: 26px;
                background-size: 100% 100%;
                //left: 0vw; 
                transform-origin: bottom right;
                top: -5vw;
                transition: 1.5s transform ease-in-out;

                &.active {
                    transform: rotate(6deg);
                }
            }
            .h1-card2 {
                position: absolute;
                color: #fff;
                top: 5vw;
                left: 4.2vw;
                font-size: 3.3vw;
                line-height: 4.5vw;
                font-family: Museo500normal;
                overflow: hidden;
                white-space: nowrap;
                //border-right: .15em solid white;
                //width: 0;
                // &.active {
                //     animation: typing 2s steps(20) 1s 1 normal both, blink-caret .75s step-end infinite;
                // }
            }
        }
    }
}
</style>