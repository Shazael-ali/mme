<script setup lang="ts">
import { api } from "@/lib/api";
import { defineProps, onMounted, ref, computed, onUnmounted, watch } from "vue";

const props = defineProps({
    lang: { type: String, required: true }
});

const slides = ref<any>([]);
const currentSlideIndex = ref(0);
const autoSlideInterval = ref<number | null>(null);
const preloadedImages = ref<HTMLImageElement[]>([]);

const preloadImages = () => {
    preloadedImages.value = [];
    bannerImages.value.forEach((image: any) => {
        const img = new Image();
        img.src = isMobile() ? image.image?.url || image.url : image.image?.url || image.url;
        preloadedImages.value.push(img);
    });
};

const fetchSlider = async () => {
    let apiUrl = `/slider?expand=local&sort=position,local.titl&lang=${props.lang}`;
    const { data }: any = await api().get(apiUrl);
    slides.value = data;
    console.log(slides.value);
    preloadImages();
};

const bannerImages = computed(() => {
    if (isMobile()) {
        if (slides.value.length && slides.value[0].attrs.mobileBanner) {
            return slides.value[0].attrs.mobileBanner;
        }
    }
    else {
        if (slides.value.length && slides.value[0].attrs.ImageBanner) {
            return slides.value[0].attrs.ImageBanner;
        }
    }
    return [];
});

const isMobile = () => {
    if (screen.width <= 760) {
        return true;
    }
    else {
        return false;
    }
}

watch(bannerImages, () => {
    preloadImages();
}, { immediate: true });

const formatDescription = (description: string | undefined) => {
    if (!description) return '';
    return description.replace(/\/nextline\//g, '<br>');
};

const changeSlide = (index: number) => {
    currentSlideIndex.value = index;
    resetAutoSlideTimer();
};

const nextSlide = () => {
    currentSlideIndex.value = (currentSlideIndex.value + 1) % bannerImages.value.length;
};

const currentBackgroundImage = computed(() => {
    if (bannerImages.value.length) {
        const currentBanner = bannerImages.value[currentSlideIndex.value];
        const imageUrl = isMobile() ?
            (currentBanner.image?.url || currentBanner.url) :
            (currentBanner.image?.url || currentBanner.url);
        return `url(${imageUrl})`;
    }
    return '';
});

const getCurrentBannerLink = computed(() => {
    if (bannerImages.value.length) {
        const currentBanner = bannerImages.value[currentSlideIndex.value];
        return currentBanner.link || '#';
    }
    return '#';
});

const startAutoSlide = () => {
    autoSlideInterval.value = setInterval(nextSlide, 6000) as unknown as number;
};

const stopAutoSlide = () => {
    if (autoSlideInterval.value !== null) {
        clearInterval(autoSlideInterval.value);
        autoSlideInterval.value = null;
    }
};

const resetAutoSlideTimer = () => {
    stopAutoSlide();
    startAutoSlide();
};

const handleBannerClick = () => {
    const link = getCurrentBannerLink.value;
    if (link && link !== '#') {
        window.open(link, '_blank');
    }
};

onMounted(async () => {
    await fetchSlider();
    startAutoSlide();
});

onUnmounted(() => {
    stopAutoSlide();
});
</script>

<template>
    <div
        class="homebanner-cont"
        id="section1"
        v-if="slides.length"
        :style="{ backgroundImage: currentBackgroundImage }"
    >
        <div
            class="homebanner"
            @click="handleBannerClick"
            :class="{ 'clickable': getCurrentBannerLink !== '#' }"
        >
            <h1 class="homebanner-h1">
                <span
                    class="first-part"
                    v-html="formatDescription(slides[0].local.attrs.bannertxt1)"
                >
                </span>
                <br>
                <span
                    class="second-part"
                    v-html="formatDescription(slides[0].local.attrs.bannertxt2)"
                >
                </span>
            </h1>
            <div
                class="dots"
                @click.stop
            >
                <button
                    v-for="(image, index) in bannerImages"
                    :key="index"
                    :class="{ active: index === currentSlideIndex }"
                    @click="changeSlide(index)"
                >
                    <div class="sub-dot">
                    </div>
                </button>
            </div>
        </div>
        <div class="custom">
            <svg
                v-if="props.lang === 'en'"
                data-name="Layer 1"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1200 120"
                preserveAspectRatio="none"
            >
                <path
                    d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                    class="shape-fill"
                    fill="white"
                >
                </path>
            </svg>
            <svg
                v-else
                data-name="Layer 1"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1200 120"
                preserveAspectRatio="none"
                class="ar-svg"
            >
                <path
                    d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                    class="shape-fill"
                    fill="white"
                >
                </path>
            </svg>
        </div>
    </div>
</template>

<style scoped lang="scss">
.homebanner-cont {
    @media (max-width: 767px) {
        height: 195vw;
        background-size: 100% 100%;
    }

    position: relative;
    background-size: 100% 100%;
    height: 59vw;
    width: 100%;
    -webkit-transition: all 0.5s ease-in-out;
    -o-transition: all 0.5s ease-in-out;
    transition: all 0.5s ease-in-out;

    .homebanner {
        @media (max-width: 767px) {
            background-size: 100% 100% !important;
            padding-left: 0px;
            padding-top: 135vw;
        }

        height: 100%;
        width: 100%;
        background-size: 100% 100% !important;
        background-position: center;
        transition: background-image 0.5s ease-in-out;
        padding-top: 33vw;
        padding-left: 5vw;

        &.clickable {
            cursor: pointer;

            &:hover {
                opacity: 0.95;
            }
        }

        .homebanner-h1 {
            margin-bottom: 3vw;
            width: fit-content;

            .first-part {
                @media (max-width: 767px) {
                    display: block;
                    font-size: 22px;
                    width: 88%;
                    margin: auto;
                    margin-bottom: 28px;
                }

                color: #FFD500;
                text-align: left;
                font-weight: bold;
                font-size: 2vw;
                font-family: 'Museo700normal';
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

        .dots {
            @media (max-width: 767px) {
                width: fit-content;
                margin: auto;
            }

            display: flex;
            gap: 2px;
            padding: 0px;

            button {
                background: rgb(0, 0, 0);
                border: 0;
                height: 13px !important;
                width: 13px;
                border-radius: 50%;
                margin-right: 8px;
                cursor: pointer;
                opacity: 0.2;
                padding: 0px;

                .sub-dot {
                    display: none;
                }

                &.active {
                    background: black;
                    opacity: 1;
                }
            }
        }
    }

    .custom {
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
            transform: rotateY(0deg) translateX(32%);
        }
    }
}
</style>
