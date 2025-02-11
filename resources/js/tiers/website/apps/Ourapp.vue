<script setup lang="ts">
import { api } from "@/lib/api";
import { onMounted, ref } from 'vue';
import { computed } from 'vue';
import { defineProps } from "vue";

const props = defineProps({
    lang: { type: String, required: true },
    frame: { type: String, required: true }
});

const items = ref<any>([]);
const firstItemImage = ref('')
const phoneRowRef = ref<HTMLElement | null>(null);
const itemsButtons = ref<HTMLElement[]>([]);
const imgRef = ref<HTMLImageElement | null>(null);
const firstTimeMobile = ref<Boolean>(false);

const fetchItems = () => {
    let apiUrl = `/items?expand=local&sort=position,local.titl&lang=${props.lang}`;
    api().get(apiUrl).then(({ data }: any) => {
        items.value = data;
        firstItemImage.value = items.value[0].attrs.phone.url;
    });
};

const widthOneSideAxe = computed(() => {
    if (!phoneRowRef.value) return 0;
    const colDimensions = phoneRowRef.value.getBoundingClientRect();
    const width = colDimensions.width;
    const widthWithoutPhone = (width - 305);
    return `${(width - 32) + widthWithoutPhone / 2 - 12}px`;
});

const activeAppItem = (itemId?: string) => {
    if (isMobile() && phoneRowRef.value && firstTimeMobile.value) {
        firstTimeMobile.value = true ; 
        console.log("first time mobile : ", firstTimeMobile.value);
        
        phoneRowRef.value.scrollIntoView({ 
            behavior: 'smooth',
            block: 'start'
        });
    }
    else{
        firstTimeMobile.value = true ; 
        console.log("first time mobile : ", firstTimeMobile.value);
    }
    if (itemId) {
        itemsButtons.value.forEach(btn => {
            btn.classList.remove('active');
            if (btn.id == itemId) {
                btn.classList.add('active');
                items.value.forEach(itemClicked => {
                    if (itemClicked.id == itemId) {
                        if (imgRef.value) {
                            imgRef.value.style.transform = 'translateX(100%);';
                            setTimeout(() => {
                                if (imgRef.value) {
                                    imgRef.value.src = itemClicked.attrs.phone.url;
                                }
                            }, 100);
                        }
                    }
                });
            }
        });
    } else {
        const firstItemButton = itemsButtons.value[0] as HTMLElement;
        firstItemButton.classList.add('active');
    }
};

const formatDescription = (description: string | undefined) => {
    if (!description) return '';
    return description.replace(/\/nextline\//g, '<br>');
};

const isMobile = () => window.matchMedia("(max-width: 991px)").matches;

onMounted(() => {
    fetchItems();
    setTimeout(activeAppItem, 1000);
});

</script>
<template>
    <div class="app-items-cont row">

        <div v-if="!isMobile()" class="app-items-col-form1 col-lg-4 col-12">
            <button v-for="(item, i) in items.slice(0, 3)" :key="item.id" :id="item.id"
                :ref="(el) => { if (el) itemsButtons[i] = el as HTMLElement }" class="app-item"
                @click="activeAppItem(item.id)">
                <img :src="item.attrs.icon.url" class="app-item-icon">
                <div class="app-item-desc">
                    <h4 class="app-item-title" v-html="formatDescription(item.local.title)">
                    </h4>
                    <p class="app-item-text" v-html="formatDescription(item.local.excerpt)">
                    </p>
                </div>
                <div class="yellow-line"></div>
            </button>
        </div>

        <div ref="phoneRowRef" class="app-items-col-img col-lg-4 col-12" >
            <div class="app-items-iphone-frame">
                <img :src="firstItemImage" class="iphone-item-active-image" ref="imgRef" />
            </div>
        </div>

        <div v-if="isMobile()" class="app-items-col-form1 col-lg-4 col-12">
            <button v-for="(item, i) in items.slice(0, 3)" :key="item.id" :id="item.id"
                :ref="(el) => { if (el) itemsButtons[i] = el as HTMLElement }" class="app-item"
                @click="activeAppItem(item.id)">
                <img :src="item.attrs.icon.url" class="app-item-icon">
                <div class="app-item-desc">
                    <h4 class="app-item-title" v-html="formatDescription(item.local.title)">
                    </h4>
                    <p class="app-item-text" v-html="formatDescription(item.local.excerpt)">
                    </p>
                </div>
                <div class="yellow-line"></div>
            </button>
        </div>

        <div class="app-items-col-form2 col-lg-4 col-12">
            <button v-for="(item, i) in items.slice(3, 6)" :key="item.id" :id="item.id"
                :ref="(el) => { if (el) itemsButtons[i + 3] = el as HTMLElement }" class="app-item"
                @click="activeAppItem(item.id)">
                <div v-if="!isMobile()" class="app-item-desc">
                    <h4 class="app-item-title" v-html="formatDescription(item.local.title)">
                    </h4>
                    <p class="app-item-text" v-html="formatDescription(item.local.excerpt)">
                    </p>
                </div>
                <img :src="item.attrs.icon.url" class="app-item-icon">
                <div v-if="isMobile()" class="app-item-desc">
                    <h4 class="app-item-title" v-html="formatDescription(item.local.title)">
                    </h4>
                    <p class="app-item-text" v-html="formatDescription(item.local.excerpt)">
                    </p>
                </div>
                <div class="yellow-line"></div>
            </button>
        </div>
    </div>
</template>
<style scoped lang="scss">
$rootPath: "../..";
$imagesPath: "#{$rootPath}/images";
@import "@scss/bootstrap";
@import "@scss/mixins/font-size";
@import "@scss/functions/flex-gap-width";

.app-items-cont {
    margin-bottom: 120px;

    @media (max-width: 991px) {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 14px;
    }

    .app-items-col-form1 {
        display: flex;
        flex-direction: column;
        justify-content: space-evenly;

        @media (max-width : 991px) {
            width: 305px;
            gap: 14px;
            padding-inline: 0;
            margin-top: 26px;
            margin-bottom: 14px;
        }

        .app-item {
            display: flex;
            justify-content: start;
            align-items: center;
            gap: 12px;
            border: 0;
            background: transparent;
            position: relative;


            .yellow-line {
                background-color: #fecd3d;
                height: 10px;
                border-radius: 4px;
                width: 0;
                bottom: -24px;
                left: 32px;
                position: absolute;
                //display: none;
                display: flex;
                justify-content: end;
                transition: width 2s ease-in-out;
                @media (max-width : 991px){
                    display: none;
                }
                &::before {
                    content: '';
                    background-color: #FECD3D;
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    border: 0;
                    display: block;
                    transform: translateY(-16px);
                    opacity: 0;
                    //display: none;
                    //transform: v-bind(widthOneSide);
                    transition: opacity 0.2s;

                    @media (max-width : 1010px) {
                        right: -12px;
                    }
                    @media (max-width : 991px){
                        display: none;
                    }
                }

                @include ar {
                    left: unset !important;
                    right: 32px !important;
                }
            }

            &.active {
                .yellow-line {
                    width: v-bind(widthOneSideAxe);

                    &::before {
                        opacity: 1;
                    }
                }
            }

            .app-item-icon {
                width: 68px;
                height: 68px;
            }

            .app-item-desc {
                @include ar {
                    text-align: right;
                }

                .app-item-title {
                    font-family: Museo700normal;
                    color: #000;
                    font-size: 16px;
                    margin-bottom: 0;
                    text-align: left;

                    @include ar {
                        text-align: right;
                    }
                }

                .app-item-text {
                    font-family: Museo300normal;
                    color: black;
                    margin-bottom: 0;
                    font-size: 12px;
                    text-align: left;

                    @include ar {
                        text-align: right;
                    }
                }
            }
        }
    }

    .app-items-col-img {
        display: flex;
        justify-content: center;

        .app-items-iphone-frame {
            background-image: url("#{$imagesPath}/phone3.png");
            height: 600px;
            background-size: 100% 100%;
            width: 305px;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
            border-radius: 42px;

            .iphone-item-active-image {
                position: absolute;
                width: 93%;
                height: 97%;
                z-index: -2;
                top: 0;
                bottom: 0;
                left: 0;
                right: 0;
                margin: auto;
                transition: transform 2s ease-in-out;
            }
        }
    }

    .app-items-col-form2 {
        display: flex;
        flex-direction: column;
        justify-content: space-evenly;

        @media (max-width : 991px) {
            width: 305px;
            gap: 14px;
            padding-inline: 0;
        }

        .app-item {
            display: flex;
            justify-content: end;
            align-items: center;
            gap: 12px;
            border: 0;
            background: transparent;
            position: relative;

            @media (max-width:991px) {
                justify-content: start;
            }

            .yellow-line {
                background-color: #fecd3d;
                height: 10px;
                border-radius: 4px;
                width: 0;
                bottom: -24px;
                right: 32px;
                position: absolute;
                display: flex;
                justify-content: start;
                transition: width 1.2s ease-in-out;
                @media (max-width : 991px){
                    display: none;
                }
                &::before {
                    content: '';
                    background-color: #FECD3D;
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    border: 0;
                    display: block;
                    transform: translateY(-16px);
                    opacity: 0;
                    transition: opacity 0.2s;

                    @media (max-width : 1010px) {
                        right: -12px;
                    }
                    @media (max-width : 991px){
                    display: none;
                    }
                }

                @include ar {
                    right: unset !important;
                    left: 32px !important;
                }
            }

            &.active {
                .yellow-line {
                    width: v-bind(widthOneSideAxe);

                    &::before {
                        opacity: 1;
                    }
                }
            }

            .app-item-icon {
                width: 68px;
                height: 68px;
            }

            .app-item-desc {
                text-align: right;

                .app-item-title {
                    @include ar {
                        text-align: left;
                        @media (max-width:991px) {
                          text-align: right;
                        }
                    }

                    @media (max-width:991px) {
                        text-align: left;
                    }

                    font-family: Museo700normal;
                    color: #000;
                    font-size: 16px;
                    margin-bottom: 0;
                }

                .app-item-text {
                    @include ar {
                        text-align: left;
                        @media (max-width:991px) {
                          text-align: right;
                        }
                    }

                    @media (max-width:991px) {
                        text-align: left;
                    }

                    font-family: Museo300normal;
                    color: black;
                    margin-bottom: 0;
                    font-size: 12px;
                }
            }
        }
    }
}</style>