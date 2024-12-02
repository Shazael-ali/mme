<script setup lang="ts">
import { api } from "@/lib/api";
import { onMounted, ref } from 'vue';
import { defineProps } from "vue";

const props = defineProps({
    lang: { type: String, required: true }
});

interface FAQ {
    id: number;
    local: {
        title: string;
        excerpt: string;
    }
}

const faqs = ref<FAQ[]>([]);
const activeIndex = ref<number | null>(null);
const heights = ref<{ [key: number]: string }>({});

const fetchFaqs = () => {
    let apiUrl = `/faq?expand=local&sort=position,local.titl&lang=${props.lang}`;
    api().get(apiUrl).then(({ data }: any) => {
        faqs.value = data;
        //console.log(faqs.value);
    });
};

const formatDescription = (description: string | undefined) => {
  if (!description) return '';
  return description.replace(/\/nextline\//g, '<br>');
};

const toggleFaq = (index: number) => {
    const answerElement = document.querySelector(`[data-faq-index="${index}"]`) as HTMLElement;

    if (activeIndex.value === index) {
        heights.value[index] = '0px';
        activeIndex.value = null;
    } else {
        if (activeIndex.value !== null) {
            heights.value[activeIndex.value] = '0px';
        }
        const scrollHeight = answerElement.scrollHeight;
        heights.value[index] = `${scrollHeight}px`;
        activeIndex.value = index;
    }
};

onMounted(() => {
    fetchFaqs();
});
</script>

<template>
    <div class="faq-quest_v2" v-for="(faq, index) in faqs" :key="index" :class="{ active: activeIndex === index }">
        <button class="quest_v2" @click="toggleFaq(index)" :class="{ active: activeIndex === index }">
            <p class="quest_v2-1">{{ faq.local.title }}</p>
            <div class="quest_v2-icon">
                <svg width="38" height="38" viewBox="0 0 48 48" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M24 4C12.98 4 4 12.98 4 24C4 35.02 12.98 44 24 44C35.02 44 44 35.02 44 24C44 12.98 35.02 4 24 4ZM29.58 25.06L22.52 32.12C22.22 32.42 21.84 32.56 21.46 32.56C21.08 32.56 20.7 32.42 20.4 32.12C19.82 31.54 19.82 30.58 20.4 30L26.4 24L20.4 18C19.82 17.42 19.82 16.46 20.4 15.88C20.98 15.3 21.94 15.3 22.52 15.88L29.58 22.94C30.18 23.52 30.18 24.48 29.58 25.06Z" />
                </svg>
            </div>
        </button>
        <div class="answV2er" 
            :data-faq-index="index" 
            :style="{ height: heights[index] || '0px' }"
            v-html="formatDescription(faq.local.excerpt)">
        </div>
    </div>
</template>

<style scoped lang="scss">
@import "@scss/bootstrap";

.faq-quest_v2 {
    @media (max-width: 991px) {
        width: 90vw;
    }

    width: 90%;
    max-width: 1200px;
    margin: auto;
    border: 0px;
    padding: 9px;
    padding-inline: 22px;
    border-radius: 17px;
    overflow: hidden;
    margin-bottom: 2vw;
    padding-bottom: 18px;

    &.active {
        border: 1px rgb(155 155 155 / 43%) solid;
    }

    .quest_v2 {
        display: flex;
        justify-content: space-between;
        background: white;
        border: 0px;
        width: 100%;
        padding: 0px;
        cursor: pointer;
        color: black;

        @media (max-width : 767px) {
            align-items: center;
        }

        .quest_v2-icon {
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: top;
            transition: transform 0.5s ease-in-out;
            color: black;

            svg {
                @media (max-width: 991px) {
                    width: 41px;
                    height: 37px;
                }

                @media (max-width: 767px) {
                    width: 40px;
                    height: 40px;
                }

                @include ar {
                    transform: rotate(180deg);
                }
            }
        }

        &.active {
            .quest_v2-icon {
                color: #ffd500;
                transform: rotate(90deg);
                @include ar {
                    transform: rotate(-90deg);
                }

            }
        }

        .quest_v2-1 {
            @media (max-width: 991px) {
                // font-size: 4.5vw;
                text-align: left;

                @include ar {
                    text-align: right;
                }
            }

            @media (max-width : 767px) {
                margin-bottom: 0px;
                font-size: 4.5vw;
            }

            font-size: 1.2em;
            font-weight: 500;
            color: black;
        }


    }

    .answV2er {
        @include ar {
            text-align: right;
        }

        @media (max-width: 991px) {
            // font-size: 3vw;
        }

        @media (max-width: 767px) {
            width: 80%;
        }

        text-align: left;
        font-size: 1em;
        overflow: hidden;
        transition: height 0.5s ease-in-out;
        padding: 0px 0;
        height: 0px;
        width: 100%;
    }
}
</style>