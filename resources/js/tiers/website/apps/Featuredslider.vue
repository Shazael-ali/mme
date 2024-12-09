<script setup lang="ts">
import { api } from "@/lib/api";
import { onMounted, ref } from 'vue';
import { defineProps } from "vue";

import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation } from 'swiper/modules';

import 'swiper/css';


const props = defineProps({
    lang: { type: String, required: true },
    header : {type : String , required :false}
});

const projects = ref<any>([]);

const fetchProject = (cid = "") => {
    let apiUrl = `/projects?expand=local&sort=position,local.titl&cid=${cid}&lang=${props.lang}`;
    api().get(apiUrl).then(({ data }: any) => {
        projects.value = data;
    });
};
const onSwiper = (swiper) => {
    //console.log(swiper);
};
const onSlideChange = () => {
    //console.log('slide change');
};

const formatDescription = (description: string | undefined) => {
  if (!description) return '';
  return description.replace(/\/nextline\//g, '<br>');
};

onMounted(() => {
    fetchProject();
});
</script> 

<template>
    <div class="projects-slider-container">
        <div class="swiper-header">
            <span data-aos="fade" v-html="formatDescription(props.header)"></span>
            <div class="navigation-buttons">

                <button class="swiper-button-prev navig-btn">
                    <svg width="32" height="32" viewBox="0 0 46 49" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="45.8068" y1="23.9694" x2="5.27192" y2="23.9694" stroke="#086531" stroke-width="5" />
                        <path d="M26.7011 46.49L4.39124 24.1802L26.7011 1.87032" stroke="#086531" stroke-width="5" />
                    </svg>
                </button>

                <button class="swiper-button-next navig-btn">
                    <svg width="32" height="32" viewBox="0 0 46 49" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <line x1="45.8068" y1="23.9694" x2="5.27192" y2="23.9694" stroke="#086531" stroke-width="5" />
                        <path d="M26.7011 46.49L4.39124 24.1802L26.7011 1.87032" stroke="#086531" stroke-width="5" />
                    </svg>
                </button>

            </div>
        </div>

        <swiper :modules="[Navigation]" 
                :slides-per-view="3" 
                :space-between="50" 
                :loop="true" 
                :navigation="{
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                }" 
                @swiper="onSwiper" 
                class="swiper-home"
                @slideChange="onSlideChange">
            <swiper-slide class="swiper-home-slide" v-for="project in projects" :key="project.id">
                <div class="project-featured-card">
                    <img :src="project.attrs?.img?.url" :alt="project.local?.title" class="prjct-featured-img">
                </div>
            </swiper-slide>
        </swiper>
    </div>
</template>

<style scoped lang="scss">
.projects-slider-container {
    .swiper-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 52px;

        span {
            font-size: 30px;
            color: #086531;
            font-weight: 700;
            font-family: "Poppins", sans-serif;
        }

        .navigation-buttons {
            display: flex;
            gap: 24px;

            .navig-btn {
                border: 0;
                background: transparent;
            }

            .swiper-button-next {
                transform: rotate(180deg);
            }
        }
    }

    .swiper-home {
        .swiper-home-slide {
            .project-featured-card {
                height: 300px;
                display: flex;
                align-items: center;
                .prjct-featured-img {
                    width: 100%;
                    height: auto;
                    border-radius: 12px;
                    max-height: 100%;
                }
            }
        }
    }
}
</style>