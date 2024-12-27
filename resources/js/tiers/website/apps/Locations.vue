<script setup lang="ts">
import { api } from '@/lib/api';
import { onMounted, ref, watch } from 'vue';
import { defineProps } from "vue";
import { translate, language } from "@/lib/metadata";
import More from "@/tiers/website/apps/More.vue";

const branches = ref<any>([]);
const filteredBranches = ref<any>([]);
const loadedImages = ref<Set<string>>(new Set());
const currentState = ref<string | null>(null);
const searchInput = ref('');
const searchResultBranches = ref<any>([]);
const sortOrder = ref('asc');
const heightContainer = ref<number>(0);

interface Branch {
    id: string;
    local: {
        title: string;
        excerpt: string;
        note: string;
    };
    attrs: {
        latitude?: string;
        longitude?: string;
        locaemail?: string;
        locaphone?: string;
        link?: string;
        city?: string;
        brancheimg: {
            url: string;
        };
    };
};
const props = defineProps({
    view: { type: String, required: true },
    imgPlacholder: { type: String, required: true }
});

const fetchBranches = async () => {
    let apiUrl = `/branches?expand=local&sort=position,local.titl&lang=${language()}`;
    await api().get(apiUrl).then(({ data }: any) => {
        branches.value = data;
        filteredBranches.value = data;
        filterBranches();
    });
};
const filterBranches = (order: string = 'asc') => {
    const sortBranches = (a: Branch, b: Branch) => {
        const comparison = a.local.title.toLowerCase().localeCompare(b.local.title.toLowerCase());
        return order.toLowerCase() === 'desc' ? -comparison : comparison;
    };

    if (currentState.value && (currentState.value.toLowerCase() === 'all')) {
        filteredBranches.value = [...branches.value].sort(sortBranches);
        searchResultBranches.value = filteredBranches.value;
        return;
    }

    filteredBranches.value = [...branches.value]
        .filter((branch: Branch) => {
            return branch.attrs.city &&
                branch.attrs.city.toLowerCase() === currentState.value?.toLowerCase();
        })
        .sort(sortBranches);

    searchResultBranches.value = filteredBranches.value;
};
const searchBranches = (event: Event) => {
    const input = event.target as HTMLInputElement;
    searchInput.value = input.value;

    if (searchInput.value) {
        const searchTerm = searchInput.value.toLowerCase();
        searchResultBranches.value = filteredBranches.value.filter((branch: Branch) => {
            return (
                branch.local.title.toLowerCase().includes(searchTerm) ||
                branch.local.excerpt.toLowerCase().includes(searchTerm) ||
                (branch.attrs.locaphone?.toLowerCase().includes(searchTerm) || false) ||
                (branch.attrs.locaemail?.toLowerCase().includes(searchTerm) || false)
            );
        });
    } else {
        searchResultBranches.value = filteredBranches.value;
    }
};
const goToMap = (branch: Branch) => {
    if (branch.attrs?.link) {
        window.open(branch.attrs.link, '_blank');
        return;
    }
    if (branch.attrs?.latitude && branch.attrs?.longitude) {
        window.open(`https://www.google.com/maps?q=${branch.attrs.latitude},${branch.attrs.longitude}`, '_blank');
        return;
    }
};
const sendEmail = (email: string) => {
    window.location.href = `mailto:${email}`;
};
const makePhoneCall = (phoneNumber: string) => {
    window.location.href = `tel:${phoneNumber}`;
};
const imageLoaded = (branchId: string) => {
    loadedImages.value.add(branchId);
};
const isImageLoaded = (branchId: string): boolean => {
    return loadedImages.value.has(branchId);
};
const mainHeight = () => {
    const container = document.querySelector('.location-details-container') as HTMLElement;
    const cardLocation = document.querySelector('.location-card') as HTMLElement;
    const mainLocation = document.querySelector('.location-details-main') as HTMLElement;

    if (container && mainLocation && searchResultBranches.value) {
        const mainHeight = mainLocation.offsetHeight;
        const adjustedHeight = mainHeight - 22 * window.innerWidth * 0.01 + 50;
        heightContainer.value = adjustedHeight;
        container.style.minHeight = `${heightContainer.value}px`;
    }
}
watch(searchResultBranches, () => {
    setTimeout(mainHeight, 0);
}, { deep: true });
onMounted(async () => {
    const pathSegments = window.location.pathname.split('/');
    currentState.value = pathSegments[pathSegments.length - 1];
    await fetchBranches();
    filterBranches();
    setTimeout(mainHeight, 0);
});
</script>
<template>
    <div class="location-details-container">
        <div class="location-details-main">
            <div class="location-search">
                <input type="text" @input="searchBranches($event)" class="location-search-input"
                    :placeholder="translate('Search')">
                <select class="location-sort" v-model="sortOrder" @change="filterBranches(sortOrder)">
                    <option value="asc" selected> {{ translate("A-Z") }}</option>
                    <option value="desc">{{ translate('Z-A') }}</option>
                </select>
            </div>
            <div class="location-card-row row">

                <div class="location-card row" v-for="branch in searchResultBranches" :key="branch.id">

                    <div class="location-card-desc col-md-6 col-12">
                        <div class="loca-card-title-row row">
                            <div class="loca-card-title col-12">
                                {{ branch.local.title }}
                            </div>
                        </div>
                        <div class="loca-card-data">
                            <div class="loca-card-data-row" @click="goToMap(branch)">
                                <svg class="loca-card-svg" width="60" height="20" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M11.9989 14.1699C9.86891 14.1699 8.12891 12.4399 8.12891 10.2999C8.12891 8.15994 9.86891 6.43994 11.9989 6.43994C14.1289 6.43994 15.8689 8.16994 15.8689 10.3099C15.8689 12.4499 14.1289 14.1699 11.9989 14.1699ZM11.9989 7.93994C10.6989 7.93994 9.62891 8.99994 9.62891 10.3099C9.62891 11.6199 10.6889 12.6799 11.9989 12.6799C13.3089 12.6799 14.3689 11.6199 14.3689 10.3099C14.3689 8.99994 13.2989 7.93994 11.9989 7.93994Z"
                                        fill="black"></path>
                                    <path
                                        d="M12.0016 22.76C10.5216 22.76 9.03164 22.2 7.87164 21.09C4.92164 18.25 1.66164 13.72 2.89164 8.33C4.00164 3.44 8.27164 1.25 12.0016 1.25C12.0016 1.25 12.0016 1.25 12.0116 1.25C15.7416 1.25 20.0116 3.44 21.1216 8.34C22.3416 13.73 19.0816 18.25 16.1316 21.09C14.9716 22.2 13.4816 22.76 12.0016 22.76ZM12.0016 2.75C9.09164 2.75 5.35164 4.3 4.36164 8.66C3.28164 13.37 6.24164 17.43 8.92164 20C10.6516 21.67 13.3616 21.67 15.0916 20C17.7616 17.43 20.7216 13.37 19.6616 8.66C18.6616 4.3 14.9116 2.75 12.0016 2.75Z"
                                        fill="black"></path>
                                </svg>
                                {{ branch.local.excerpt }}
                            </div>
                            <div class="loca-card-data-row" @click="sendEmail(branch.attrs.locaemail)">
                                <svg class="loca-card-svg" width="60" height="20" viewBox="0 0 20 21" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14.168 17.933H5.83464C2.79297 17.933 1.04297 16.183 1.04297 13.1414V7.30802C1.04297 4.26636 2.79297 2.51636 5.83464 2.51636H14.168C17.2096 2.51636 18.9596 4.26636 18.9596 7.30802V13.1414C18.9596 16.183 17.2096 17.933 14.168 17.933ZM5.83464 3.76636C3.4513 3.76636 2.29297 4.92469 2.29297 7.30802V13.1414C2.29297 15.5247 3.4513 16.683 5.83464 16.683H14.168C16.5513 16.683 17.7096 15.5247 17.7096 13.1414V7.30802C17.7096 4.92469 16.5513 3.76636 14.168 3.76636H5.83464Z"
                                        fill="black"></path>
                                    <path
                                        d="M10.001 10.9496C9.30095 10.9496 8.59262 10.7329 8.05096 10.2913L5.44262 8.20792C5.17595 7.99125 5.12596 7.59958 5.34262 7.33292C5.55929 7.06625 5.95096 7.01625 6.21763 7.23292L8.82595 9.31625C9.45928 9.82459 10.5343 9.82459 11.1676 9.31625L13.776 7.23292C14.0426 7.01625 14.4426 7.05792 14.651 7.33292C14.8676 7.59958 14.826 7.99959 14.551 8.20792L11.9426 10.2913C11.4093 10.7329 10.701 10.9496 10.001 10.9496Z"
                                        fill="black"></path>
                                </svg>
                                {{ branch.attrs.locaemail }}
                            </div>
                            <div class="loca-card-data-row" @click="makePhoneCall(branch.attrs.locaphone)">
                                <svg class="loca-card-svg" width="60" height="20" viewBox="0 0 20 21" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14.543 19.183C13.6013 19.183 12.6096 18.958 11.5846 18.5247C10.5846 18.0997 9.5763 17.5164 8.59297 16.808C7.61797 16.0914 6.6763 15.2914 5.78464 14.4164C4.9013 13.5247 4.1013 12.583 3.39297 11.6164C2.6763 10.6164 2.1013 9.61636 1.69297 8.64969C1.25964 7.61636 1.04297 6.61636 1.04297 5.67469C1.04297 5.02469 1.15964 4.40802 1.38464 3.83302C1.61797 3.24136 1.99297 2.69136 2.5013 2.21636C3.14297 1.58302 3.8763 1.26636 4.65964 1.26636C4.98464 1.26636 5.31797 1.34136 5.6013 1.47469C5.9263 1.62469 6.2013 1.84969 6.4013 2.14969L8.33464 4.87469C8.50964 5.11636 8.64297 5.34969 8.73464 5.58302C8.84297 5.83302 8.9013 6.08302 8.9013 6.32469C8.9013 6.64136 8.80964 6.94969 8.63464 7.24136C8.50964 7.46636 8.31797 7.70802 8.0763 7.94969L7.50964 8.54136C7.51797 8.56636 7.5263 8.58302 7.53464 8.59969C7.63464 8.77469 7.83464 9.07469 8.21797 9.52469C8.6263 9.99136 9.00964 10.4164 9.39297 10.808C9.88464 11.2914 10.293 11.6747 10.6763 11.9914C11.1513 12.3914 11.4596 12.5914 11.643 12.683L11.6263 12.7247L12.2346 12.1247C12.493 11.8664 12.743 11.6747 12.9846 11.5497C13.443 11.2664 14.0263 11.2164 14.6096 11.458C14.8263 11.5497 15.0596 11.6747 15.3096 11.8497L18.0763 13.8164C18.3846 14.0247 18.6096 14.2914 18.743 14.608C18.868 14.9247 18.9263 15.2164 18.9263 15.508C18.9263 15.908 18.8346 16.308 18.6596 16.683C18.4846 17.058 18.268 17.383 17.993 17.683C17.518 18.208 17.0013 18.583 16.4013 18.8247C15.8263 19.058 15.2013 19.183 14.543 19.183ZM4.65964 2.51636C4.2013 2.51636 3.7763 2.71636 3.36797 3.11636C2.98464 3.47469 2.71797 3.86636 2.5513 4.29136C2.3763 4.72469 2.29297 5.18302 2.29297 5.67469C2.29297 6.44969 2.4763 7.29136 2.84297 8.15802C3.21797 9.04136 3.74297 9.95802 4.40964 10.8747C5.0763 11.7914 5.83464 12.683 6.66797 13.5247C7.5013 14.3497 8.4013 15.1164 9.3263 15.7914C10.2263 16.4497 11.1513 16.983 12.068 17.3664C13.493 17.9747 14.8263 18.1164 15.9263 17.658C16.3513 17.483 16.7263 17.2164 17.068 16.833C17.2596 16.6247 17.4096 16.3997 17.5346 16.133C17.6346 15.9247 17.6846 15.708 17.6846 15.4914C17.6846 15.358 17.6596 15.2247 17.593 15.0747C17.568 15.0247 17.518 14.933 17.3596 14.8247L14.593 12.858C14.4263 12.7414 14.2763 12.658 14.1346 12.5997C13.9513 12.5247 13.8763 12.4497 13.593 12.6247C13.4263 12.708 13.2763 12.833 13.1096 12.9997L12.4763 13.6247C12.1513 13.9414 11.6513 14.0164 11.268 13.8747L11.043 13.7747C10.7013 13.5914 10.3013 13.308 9.85964 12.933C9.45964 12.5914 9.0263 12.1914 8.5013 11.6747C8.09297 11.258 7.68464 10.8164 7.25964 10.3247C6.86797 9.86636 6.58464 9.47469 6.40964 9.14969L6.30964 8.89969C6.25964 8.70802 6.24297 8.59969 6.24297 8.48302C6.24297 8.18302 6.3513 7.91636 6.55964 7.70802L7.18464 7.05802C7.3513 6.89136 7.4763 6.73302 7.55964 6.59136C7.6263 6.48302 7.6513 6.39136 7.6513 6.30802C7.6513 6.24136 7.6263 6.14136 7.58464 6.04136C7.5263 5.90802 7.43464 5.75802 7.31797 5.59969L5.38464 2.86636C5.3013 2.74969 5.2013 2.66636 5.0763 2.60802C4.94297 2.54969 4.8013 2.51636 4.65964 2.51636ZM11.6263 12.733L11.493 13.2997L11.718 12.7164C11.6763 12.708 11.643 12.7164 11.6263 12.733Z"
                                        fill="black"></path>
                                </svg>
                                <span class="phone-inner">
                                    {{ branch.attrs.locaphone }}
                                </span>
                            </div>
                        </div>
                        <div class="loca-card-txt row">
                            <More :text=branch.local.attrs.note :nb="210" />
                        </div>


                        <button class="loca-card-btn col-6" @click="goToMap(branch)">
                            {{ props.view }}
                        </button>
                    </div>
                    <div class="location-card-pic-col col-md-6 col-12">
                        <img class="location-card-img" v-show="isImageLoaded(branch.id)" 
                             :src="branch.attrs.brancheimg.url ? branch.attrs.brancheimg.url : props.imgPlacholder"
                             @load="imageLoaded(branch.id)" alt="Branch Image">
                        <div v-show="!isImageLoaded(branch.id)" class="card">
                            <div class="card-image loading">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>
<style scoped lang="scss">
@import "@scss/bootstrap";

.location-details-container {
    width: 100%;
    padding: 0;
    margin: 0;
    max-width: unset;
    margin-bottom: 37px;
    position: relative;

    .location-details-main {
        width: 85%;
        max-width: 1700px;
        margin: auto;
        border-radius: 24px;
        padding-top: 46px;
        overflow: hidden;
        position: relative;
        left: 0;
        right: 0;
        background: white;
        margin-top: -22vw;

        @media(max-width: 767px) {
            padding-top: 17px;
        }

        .location-search {
            margin-bottom: 35px;
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 12px;

            .location-search-input {
                border: 2px solid #1d1d1b;
                border-radius: 21px;
                width: 26vw;
                max-width: 400px;
                height: 58px;
                color: #1d1d1b;
                padding-inline: 22px;

                &:focus {
                    outline: none;
                    border: 2px solid #FEDC00;
                }

                @media (max-width: 767px) {
                    width: 67%;
                }
            }

            .location-sort {
                margin-bottom: 35px;
                display: flex;
                border: 2px solid #FEDC00;
                border-radius: 45px;
                padding-inline: 12px;
                padding-block: 6px;
                color: #1D1D1B;
                appearance: none;
                -webkit-appearance: none;
                -moz-appearance: none;
                background: transparent;
                margin-block: auto;
                //margin-bottom: 35px;
                border-radius: 14px;
                background: #fedc00;
                font-weight: 500;

                &::-ms-expand {
                    display: none;
                }

                &:focus {
                    outline: none;
                    border: 2px solid #fedc00;
                }
            }
        }

        .location-card-row {
            width: 100%;
            margin: auto;
            padding-inline: 36px;
            gap: 36px;
            width: 100%;

            @media(max-width: 767px) {
                padding-inline: 0px;
            }

            .location-card {
                margin-inline: auto;



                .location-card-desc {
                    @media(max-width: 767px) {
                        padding-inline: 0;
                        justify-content: start;
                        gap: 12px;
                    }

                    display: flex;
                    flex-wrap: wrap;
                    justify-content: space-between;
                    gap: 12px;
                    height: fit-content;

                    .loca-card-title-row {
                        padding-block: 16px;
                        justify-content: space-between;
                        width: 100%;

                        .loca-card-title {
                            font-family: Museo700normal;
                            font-size: 45px;
                            padding: 0;
                            width: 100%;
                            padding-inline: 12px;

                            @media (max-width: 767px) {
                                font-size: 40px;
                                text-align: center;
                            }
                        }

                        .loca-card-icons {
                            display: flex;
                            align-items: center;
                            width: fit-content;
                        }

                        .title-loader {
                            position: relative;
                            background-color: #8d8d8d;
                            overflow: hidden;
                        }

                        .title-loader::after {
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
                    }

                    .loca-card-data {
                        display: flex;
                        flex-direction: column;
                        gap: 12px;

                        .loca-card-data-row {
                            display: flex;
                            align-items: center;
                            cursor: pointer;
                            width: fit-content;
                            gap: 12px;

                            .loca-card-svg {
                                background: #ffd500;
                                height: 34px;
                                padding-block: 6px;
                                width: 34px;
                                border-radius: 7px;
                            }

                            .phone-inner {
                                @include ar {
                                    direction: ltr;
                                }
                            }

                            font-family: Museo300normal;
                            font-size: 14px;
                        }
                    }

                    .loca-card-txt {
                        width: 100%;
                        margin: auto;
                        font-family: Museo500normal;
                        padding-right: 65px;

                        @include ar {
                            padding-right: 0px;
                        }

                        @media (max-width: 767px) {
                            padding-right: 0px;
                        }
                    }

                    .loca-card-btn {
                        font-family: Museo700normal;
                        background-color: #ffd500;
                        width: fit-content;
                        padding-block: 8px;
                        padding-inline: 34px;
                        color: #000;
                        border-radius: 4px;
                        border: 0;
                        height: fit-content;

                        @media (max-width: 767px) {
                            margin-top: 24px;
                            margin-bottom: 24px;
                        }
                    }
                }

                .location-card-pic-col {
                    position: relative;
                    overflow: hidden;
                    max-height: 375px;
                    padding-top: 24px;

                    @media(max-width: 767px) {
                        padding: 0;
                        height: 250px;
                    }

                    .location-card-img {
                        border-radius: 22px;
                        //object-fit: cover;
                        width: 100%;
                        height: 100%;
                    }
                }
            }
        }
    }
}

.card {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 18vw;
}

.card-image.loading {
    height: 100%;
    width: 100vw;
    border-radius: 0px;
}

.loading {
    position: relative;
    background-color: #8d8d8d;
    //overflow: hidden;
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
}</style>