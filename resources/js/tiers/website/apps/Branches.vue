<script setup lang="ts">
import { api } from '@/lib/api';
import { onMounted, ref, watch } from 'vue';
import { defineProps } from "vue";
import { translate } from "@/lib/metadata";
import { signUrl } from '@googlemaps/url-signature';
import { metadata } from '@/lib/metadata';

const props = defineProps({
    lang: { type: String, required: true },
    excerpt: { type: String, required: true },
    sSelect: { type: String, required: true },
    bSelect: { type: String, required: true },
    rSelect: { type: String, required: true },
    defaultc: { type: String, required: true },
    defaultb: { type: String, required: true },
    map: { type: String, required: true }
});

const apiKey = metadata()?.googleMapApiKey as string;
const secretKey = metadata()?.googleMapSecretKey as string;

const branches = ref<any>([]);
const filteredBranches = ref<any>([]);
const selectedCity = ref('');
const selectedBranch = ref('');
const map = ref<google.maps.Map | null>(null);
const markers = ref<google.maps.Marker[]>([]);
const isDropdownOpen = ref(false);
const searchInput = ref('');
const filteredBranchOptions = ref<any>([]);

const cityCoordinates: { [key: string]: { lat: number, lng: number, zoom: number } } = {
    default: { lat: 33.8547, lng: 35.8623, zoom: 8 },
    beirut: { lat: 33.8938, lng: 35.5018, zoom: 12 },
    mount: { lat: 33.8101, lng: 35.5973, zoom: 10 },
    north: { lat: 34.4381, lng: 35.8308, zoom: 10 },
    south: { lat: 33.2721, lng: 35.2033, zoom: 10 },
    bekaa: { lat: 33.8463, lng: 35.9019, zoom: 10 },
    nabatieh: { lat: 33.3772, lng: 35.4838, zoom: 10 },
    akkar: { lat: 34.5440, lng: 36.0798, zoom: 10 },
    baalbek: { lat: 34.0047, lng: 36.2110, zoom: 10 }
};

const loadGoogleMapsApi = () => {
    return new Promise<void>((resolve, reject) => {
        if (window.google && window.google.maps) {
            resolve();
        } else {
            const script = document.createElement('script');
            script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&v=beta&libraries=marker`;
            const signedUrl = signUrl(script.src, secretKey);
            script.src = signedUrl.href;
            script.async = true;
            script.defer = true;
            script.onerror = reject;
            script.onload = () => resolve();
            document.head.appendChild(script);

        }
    });
};

const fetchBranches = () => {
    let apiUrl = `/branches?expand=local&sort=position,local.titl&lang=${props.lang}`;
    api().get(apiUrl).then(({ data }: any) => {
        branches.value = data;
        filteredBranches.value = data;
        initMap(cityCoordinates.default);
    });
};

const initMap = (coordinates: { lat: number, lng: number, zoom: number }) => {
    if (typeof google === 'undefined') {
        console.error('Google Maps API not loaded');
        return;
    }
    if (map.value) {
        markers.value.forEach(marker => {
            marker.setMap(null);
            google.maps.event.clearListeners(marker, 'click');
        });
        markers.value = [];
        google.maps.event.clearInstanceListeners(map.value);
    }
    const mapOptions: google.maps.MapOptions = {
        center: coordinates,
        zoom: coordinates.zoom,
        restriction: {
            latLngBounds: {
                north: 34.6923,
                south: 33.0479,
                east: 36.6231,
                west: 35.1037
            },
            strictBounds: false
        },
        streetViewControl: false,
        mapTypeControl: false,
    };
    const mapElement = document.getElementById('map');
    if (mapElement) {
        map.value = new google.maps.Map(mapElement, mapOptions);
        google.maps.event.addListenerOnce(map.value, 'idle', () => {
            createMarkers();
        });
    }
};

const createMarkers = () => {
    if (!map.value) return;
    markers.value.forEach(marker => {
        marker.setMap(null);
        google.maps.event.clearListeners(marker, 'click');
    });
    markers.value = [];
    filteredBranches.value.forEach((branch: any) => {
        if (branch.attrs.latitude && branch.attrs.longitude) {
            const position = {
                lat: parseFloat(branch.attrs.latitude),
                lng: parseFloat(branch.attrs.longitude)
            };
            const marker = new google.maps.Marker({
                position: position,
                map: map.value,
                animation: google.maps.Animation.DROP,
            });
            const infoWindow = new google.maps.InfoWindow({
                content: `
                    <div style="font-family: Arial, sans-serif; padding: 5px;">
                        <div style="font-weight: bold; margin-bottom: 5px;">${branch.local.title}</div>
                        <a href="https://www.google.com/maps/search/?api=1&query=${position.lat},${position.lng}" target="_blank" style="color: #4285F4; text-decoration: none; border: 0px; outline: none;">View on larger map</a>
                    </div> `
            });
            marker.addListener('click', () => {
                selectedBranch.value = branch.id;
                const branchSelect = document.querySelector('.selectbranche') as HTMLSelectElement;
                if (branchSelect) {
                    branchSelect.value = branch.id;
                }
                showBranchInfo(branch);
                searchInput.value = branch.local.title;
                if (branch.attrs.latitude && branch.attrs.longitude) {
                    const position = {
                        lat: parseFloat(branch.attrs.latitude),
                        lng: parseFloat(branch.attrs.longitude)
                    };
                    if (map.value) {
                        map.value.setCenter(position);
                        map.value.setZoom(15);
                        infoWindow.open(map.value, marker);
                    }
                }
            });
            markers.value.push(marker);
        }
    });
};

const showBranchInfo = (branch: any) => {
    const showArea: HTMLElement | null = document.getElementById('branche');
    const header: HTMLElement | null = document.getElementById('branch-h4');
    if (showArea) {
        showArea.style.display = 'block';
        const imgElement = showArea.querySelector('.branche-img') as HTMLImageElement;
        if (imgElement) {
            imgElement.src = branch.attrs.brancheimg.url;
        }
        const LocationElement = showArea.querySelector('.data-location') as HTMLElement;
        if (LocationElement) {
            LocationElement.textContent = branch.local.excerpt;
        }
        const emailElement = showArea.querySelector('.data-email') as HTMLElement;
        if (emailElement) {
            emailElement.textContent = branch.attrs.locaemail;
        }
        const phoneElement = showArea.querySelector('.data-phone') as HTMLElement;
        if (phoneElement) {
            phoneElement.textContent = branch.attrs.locaphone;
        }
        if (header) {
            header.style.display = 'block';
        }
        highlightSelectedBranch(branch);
    }

};

const highlightSelectedBranch = (selectedBranch: any) => {
    markers.value.forEach(marker => marker.setMap(null));
    markers.value = [];
    if (selectedBranch.attrs.latitude && selectedBranch.attrs.longitude) {
        const position = {
            lat: parseFloat(selectedBranch.attrs.latitude),
            lng: parseFloat(selectedBranch.attrs.longitude)
        };
        const marker = new google.maps.Marker({
            position: position,
            map: map.value,
        });
        const infoWindow = new google.maps.InfoWindow({
            content: `
                    <div style="font-family: Arial, sans-serif; padding: 5px;">
                        <div style="font-weight: bold; margin-bottom: 5px;">${selectedBranch.local.title}</div>
                        <a href="https://www.google.com/maps/search/?api=1&query=${position.lat},${position.lng}" target="_blank" style="color: #4285F4; text-decoration: none; border: 0px; outline: none;">View on larger map</a>
                    </div> `
        });
        marker.addListener('click', () => {
            infoWindow.open(map.value, marker);
        });

        markers.value.push(marker);
        if (map.value) {
            map.value.setCenter(position);
            map.value.setZoom(15);
        }
    }
};

const selectBranch = (branch: any) => {
    selectedBranch.value = branch.id;
    searchInput.value = branch.local.title;
    isDropdownOpen.value = false;
    showBranchInfo(branch);

    if (branch.attrs.latitude && branch.attrs.longitude) {
        const position = {
            lat: parseFloat(branch.attrs.latitude),
            lng: parseFloat(branch.attrs.longitude)
        };
        if (map.value) {
            map.value.setCenter(position);
            map.value.setZoom(15);
        }
    }
};

const filterBranchOptions = () => {
    if (searchInput.value) {
        filteredBranchOptions.value = filteredBranches.value.filter((branch: any) =>
            branch.local.title.toLowerCase().includes(searchInput.value.toLowerCase())
        );
    } else {
        filteredBranchOptions.value = filteredBranches.value;
    }
};

const filterBranches = (event: Event) => {
    const target = event.target as HTMLSelectElement;
    const selectedCityId = target.value;
    selectedCity.value = selectedCityId;
    selectedBranch.value = '';
    searchInput.value = '';
    const brancheArea = document.getElementById('branche');
    if (brancheArea) {
        brancheArea.style.display = 'none';
    }
    if (selectedCityId === 'default' || selectedCityId === '') {
        filteredBranches.value = branches.value;
        initMap(cityCoordinates.default);
    } else {
        filteredBranches.value = branches.value.filter((branch: any) =>
            branch.attrs.city === selectedCityId
        );
        initMap(cityCoordinates[selectedCityId]);
    }
    selectedBranch.value = '';
    searchInput.value = props.defaultb;
};

const showBranche = (branch: any) => {
    const brancheArea = document.getElementById('branche');
    const header: HTMLElement | null = document.getElementById('branch-h4');
    if (branch.id === 'default') {
        if (selectedCity.value && selectedCity.value !== 'default') {
            createMarkers();
            if (map.value && cityCoordinates[selectedCity.value]) {
                map.value.setCenter(cityCoordinates[selectedCity.value]);
                map.value.setZoom(cityCoordinates[selectedCity.value].zoom);
            }
        } else {
            createMarkers();
            if (map.value) {
                map.value.setCenter(cityCoordinates.default);
                map.value.setZoom(cityCoordinates.default.zoom);
            }
        }
        if (brancheArea) {
            brancheArea.style.display = 'none';
        }
        if (header) {
            header.style.display = 'none';
        }
        selectedBranch.value = '';
        searchInput.value = props.defaultb;
        isDropdownOpen.value = false;
    } else {
        selectBranch(branch);
        if (header) {
            header.style.display = 'block';
        }
    }
};

const handleInput = () => {
    isDropdownOpen.value = true;
    filterBranchOptions();
};

const handleBlur = () => {
    setTimeout(() => {
        isDropdownOpen.value = false;
    }, 200);
};

const toggleDropdown = () => {
    isDropdownOpen.value = !isDropdownOpen.value;
};
onMounted(async () => {
    await loadGoogleMapsApi();
    await fetchBranches();
    const header: HTMLElement | null = document.getElementById('branch-h4');
    if (header) {
        header.style.display = 'none';
    }
});
watch(filteredBranches, () => {
    filteredBranchOptions.value = filteredBranches.value;
}, { immediate: true });

</script>

<template>
    <div class="map-sec row">
        <div class="form-location-col col-12 col-lg-6">
            <h2 class="form-location-h2">
                {{ props.excerpt }}
            </h2>
            <div class='locations'>
                <h4 class="branches_v2-h4">
                    {{ props.sSelect }}
                </h4>
                <select class='selectcity' @change="filterBranches">
                    <option id='default' value="default">
                        {{ props.defaultc }}
                    </option>
                    <option id='beirut' value="beirut" lat="33.8938" long="35.5018">
                        {{ translate("Beirut") }}
                    </option>
                    <option id='mount' value="mount" lat="33.8101" long="35.5973">
                        {{ translate("Mount Lebanon") }}
                    </option>
                    <option id='north' value="north" lat="34.4381" long="35.8308">
                        {{ translate("North Governorate") }}
                    </option>
                    <option id='south' value="south" lat="33.2721" long="35.2033">
                        {{ translate("South Governorate") }}
                    </option>
                    <option id='bekaa' value="bekaa" lat="33.8463" long="35.9019">
                        {{ translate("Bekaa") }}
                    </option>
                    <option id='nabatieh' value="nabatieh" lat="33.3772" long="35.4838">
                        {{ translate("Nabatieh") }}
                    </option>
                    <option id='akkar' value="akkar" lat="34.5440" long="36.0798">
                        {{ translate("Akkar") }}
                    </option>
                    <option id='baalbek' value="baalbek" lat="34.0047" long="36.2110">
                        {{ translate("Baalbek-El Hermel") }}
                    </option>
                </select>
                <h4 class="branches_v2-h4">
                    {{ props.bSelect }}
                </h4>
                <div class="selectbranche-wrapper">
                    <div class="selectbranche" @click="toggleDropdown">
                        <input type="text" :placeholder="translate('Search')" v-model="searchInput" @input="handleInput"
                            @blur="handleBlur">
                        <div class="dropdown" v-show="isDropdownOpen">
                            <button class="option" @click.stop="showBranche({ id: 'default' })">
                                {{ props.defaultb }}
                            </button>
                            <button v-for="branch in filteredBranchOptions" :key="branch.id" class="option"
                                :class="{ 'active': selectedBranch === branch.id }" @click.stop="showBranche(branch)">
                                {{ branch.local.title }}
                            </button>
                        </div>
                    </div>
                </div>
                <h4 class="branches_v2-h4" id="branch-h4">
                    {{ props.rSelect }}
                </h4>
                <div class="branche" id="branche">
                    <img src="" alt="Branche Image" loading="eager" class="branche-img">
                    <div class="data-line">
                        <div class="svg-data">
                            <svg width="18" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.9999 11.8083C8.2249 11.8083 6.7749 10.3667 6.7749 8.58334C6.7749 6.8 8.2249 5.36667 9.9999 5.36667C11.7749 5.36667 13.2249 6.80834 13.2249 8.59167C13.2249 10.375 11.7749 11.8083 9.9999 11.8083ZM9.9999 6.61667C8.91657 6.61667 8.0249 7.5 8.0249 8.59167C8.0249 9.68334 8.90824 10.5667 9.9999 10.5667C11.0916 10.5667 11.9749 9.68334 11.9749 8.59167C11.9749 7.5 11.0832 6.61667 9.9999 6.61667Z"
                                    fill="#292D32" />
                                <path
                                    d="M9.9999 18.9667C8.76657 18.9667 7.5249 18.5 6.55824 17.575C4.0999 15.2083 1.38324 11.4333 2.40824 6.94166C3.33324 2.86666 6.89157 1.04166 9.9999 1.04166C9.9999 1.04166 9.9999 1.04166 10.0082 1.04166C13.1166 1.04166 16.6749 2.86666 17.5999 6.94999C18.6166 11.4417 15.8999 15.2083 13.4416 17.575C12.4749 18.5 11.2332 18.9667 9.9999 18.9667ZM9.9999 2.29166C7.5749 2.29166 4.45824 3.58332 3.63324 7.21666C2.73324 11.1417 5.1999 14.525 7.43324 16.6667C8.8749 18.0583 11.1332 18.0583 12.5749 16.6667C14.7999 14.525 17.2666 11.1417 16.3832 7.21666C15.5499 3.58332 12.4249 2.29166 9.9999 2.29166Z"
                                    fill="#292D32" />
                            </svg>
                        </div>
                        <div class="data-location">
                        </div>
                    </div>
                    <div class="data-line">
                        <div class="svg-data">
                            <svg width="18" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M14.1665 17.7083H5.83317C2.7915 17.7083 1.0415 15.9583 1.0415 12.9167V7.08332C1.0415 4.04166 2.7915 2.29166 5.83317 2.29166H14.1665C17.2082 2.29166 18.9582 4.04166 18.9582 7.08332V12.9167C18.9582 15.9583 17.2082 17.7083 14.1665 17.7083ZM5.83317 3.54166C3.44984 3.54166 2.2915 4.69999 2.2915 7.08332V12.9167C2.2915 15.3 3.44984 16.4583 5.83317 16.4583H14.1665C16.5498 16.4583 17.7082 15.3 17.7082 12.9167V7.08332C17.7082 4.69999 16.5498 3.54166 14.1665 3.54166H5.83317Z"
                                    fill="#1D1D1B" />
                                <path
                                    d="M9.99998 10.725C9.29998 10.725 8.59165 10.5083 8.04998 10.0666L5.44164 7.98331C5.17498 7.76664 5.12498 7.37497 5.34165 7.10831C5.55831 6.84164 5.94998 6.79164 6.21665 7.00831L8.82497 9.09164C9.45831 9.59998 10.5333 9.59998 11.1666 9.09164L13.775 7.00831C14.0416 6.79164 14.4416 6.83331 14.65 7.10831C14.8666 7.37497 14.825 7.77498 14.55 7.98331L11.9416 10.0666C11.4083 10.5083 10.7 10.725 9.99998 10.725Z"
                                    fill="#1D1D1B" />
                            </svg>
                        </div>
                        <div class="data-email">
                        </div>
                    </div>
                    <div class="data-line">
                        <div class="svg-data">
                            <svg width="18" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12.5002 18.9583H7.50016C3.82516 18.9583 2.7085 17.8417 2.7085 14.1667V5.83332C2.7085 2.15832 3.82516 1.04166 7.50016 1.04166H12.5002C16.1752 1.04166 17.2918 2.15832 17.2918 5.83332V14.1667C17.2918 17.8417 16.1752 18.9583 12.5002 18.9583ZM7.50016 2.29166C4.51683 2.29166 3.9585 2.85832 3.9585 5.83332V14.1667C3.9585 17.1417 4.51683 17.7083 7.50016 17.7083H12.5002C15.4835 17.7083 16.0418 17.1417 16.0418 14.1667V5.83332C16.0418 2.85832 15.4835 2.29166 12.5002 2.29166H7.50016Z"
                                    fill="#1D1D1B" />
                                <path
                                    d="M11.6668 5.20834H8.3335C7.99183 5.20834 7.7085 4.92501 7.7085 4.58334C7.7085 4.24168 7.99183 3.95834 8.3335 3.95834H11.6668C12.0085 3.95834 12.2918 4.24168 12.2918 4.58334C12.2918 4.92501 12.0085 5.20834 11.6668 5.20834Z"
                                    fill="#292D32" />
                                <path
                                    d="M10.0002 16.55C8.94183 16.55 8.0835 15.6917 8.0835 14.6333C8.0835 13.575 8.94183 12.7167 10.0002 12.7167C11.0585 12.7167 11.9168 13.575 11.9168 14.6333C11.9168 15.6917 11.0585 16.55 10.0002 16.55ZM10.0002 13.9583C9.6335 13.9583 9.3335 14.2583 9.3335 14.625C9.3335 14.9917 9.6335 15.2917 10.0002 15.2917C10.3668 15.2917 10.6668 14.9917 10.6668 14.625C10.6668 14.2583 10.3668 13.9583 10.0002 13.9583Z"
                                    fill="#292D32" />
                            </svg>
                        </div>
                        <div class="data-phone">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="map-col col-12 col-lg-6">
            <div id="map">
            </div>
        </div>
    </div>
</template>

<style scoped lang="scss">
@import "@scss/bootstrap";

.map-sec {
    background-color: #fff;
    border-radius: 30px;
    width: 90%;
    max-width: 1345px;
    margin: auto;
    height: fit-content;
    position: absolute;
    top: -30vw;
    box-shadow: 0px 2px 34px #0000001f;
    right: 0;
    left: 0;

    @media (max-width: 767px) {
        top: -475px;
        position: relative;
        width: 100%;
    }

    .form-location-col {
        padding-top: 80px;
        padding-left: 80px;

        @media (max-width: 767px) {
            padding-top: 40px;
            padding-left: unset;
            padding-inline: 12px;
            justify-content: center;
            flex-direction: column;
            display: flex;
            align-items: center;
        }

        @include ar {
            padding-right: 80px;
            padding-left: unset;
        }

        .form-location-h2 {
            @media (max-width: 767px) {
                display: -webkit-box;
                -webkit-line-clamp: 1;
                -webkit-box-orient: vertical;
                overflow-y: hidden;
            }

            font-size: 26px;
            font-weight: 600;
            font-family: Museo500normal;
            color: #1D1D1B;
            margin-bottom: 42px;
        }

        .locations {
            @media (max-width: 767px) {
                width: 100%;
                text-align: center;
            }

            .branches_v2-h4 {
                font-size: 17px;
                color: #1D1D1B;
                font-family: Museo500normal;
                //display: none;

                @media (max-width: 767px) {
                    font-size: 24px;
                    margin-bottom: 16px;
                }
            }

            .selectcity {
                background-color: #F2F2F2;
                border: 0;
                width: 90%;
                height: 53px;
                margin-top: 3px;
                border-radius: 7px;
                font-size: 18px;
                padding-inline: 14px;
                color: #868686;
                -webkit-appearance: none;
                -moz-appearance: none;
                appearance: none;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23000000' stroke-width='1' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 0.5rem center;
                background-size: 1.5em;
                margin-bottom: 30px;

                @include ar {
                    background-position: left 0.5rem center;
                }

                &:focus {
                    outline: none;
                    border-color: transparent;
                }

                option {
                    margin-bottom: 2px;

                    &:hover {
                        background-color: #868686 !important;
                        color: #F2F2F2 !important;
                    }
                }
            }

            .selectbranche-wrapper {
                position: relative;

                #branch-h4 {
                    display: none;
                }

                .selectbranche {
                    background-color: #F2F2F2;
                    border: 0;
                    width: 90%;
                    height: 53px;
                    margin-top: 3px;
                    border-radius: 7px;
                    font-size: 18px;
                    padding-inline: 14px;
                    color: #868686;
                    -webkit-appearance: none;
                    -moz-appearance: none;
                    appearance: none;
                    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23000000' stroke-width='1' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
                    background-repeat: no-repeat;
                    background-position: right 0.5rem center;
                    background-size: 1.5em;
                    margin-bottom: 30px;
                    position: relative;
                    cursor: pointer;

                    @media (max-width:767px) {
                        margin: auto;
                        text-align: left;
                    }

                    input {
                        width: fit-content;
                        padding: 8px;
                        border: 0;
                        border-radius: 4px;
                        background: transparent;
                        height: 100%;
                        color: #868686;
                        outline: none;

                        &:focus {
                            border: 0;
                        }
                    }

                    .dropdown {
                        position: absolute;
                        top: 100%;
                        background-color: #f2f2f2;
                        color: #868686;
                        border-radius: 8px;
                        width: 100%;
                        left: 0;
                        padding-block: 12px;
                        display: flex;
                        flex-direction: column;
                        gap: 9px;
                        max-height: 281px;
                        overflow: scroll;
                        overflow-x: hidden;

                        @media (max-width:767px) {
                            z-index: 6;
                        }

                        .option {
                            padding-inline: 20px;
                            padding-block: 1px;
                            border: 0;
                            text-align: left;
                            background-color: #F2F2F2;
                            color: #868686;
                            height: 29px;

                            &:hover {
                                background-color: #1967D2;
                                color: white;
                            }

                            @include ar {
                                text-align: right;
                            }
                        }
                    }

                    @include ar {
                        background-position: left 0.5rem center;
                    }

                    &:focus {
                        outline: none;
                        border-color: transparent;
                    }
                }
            }

            .branche {
                display: none;
                border: 1px solid #E6E6E6;
                width: 60%;
                overflow: hidden;
                margin-top: 20px;
                border-radius: 8px;
                padding-bottom: 18px;
                margin-bottom: 90px;

                @media (max-width:767px) {
                    margin-inline: auto;
                    margin-bottom: 50px;
                    margin-top: 30px;
                    width: 90%;
                }

                .branche-img {
                    width: 100%;
                    max-height: 325px;
                }

                .data-line {
                    display: flex;
                    gap: 12px;
                    margin-top: 12px;

                    .svg-data {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        background: #FFD500;
                        padding: 3px;
                        border-radius: 5px;
                        margin-left: 14px;
                    }

                    .data-email,
                    .data-phone {
                        @include ar {
                            direction: ltr;
                        }
                    }
                }

            }
        }
    }

    .map-col {
        margin-bottom: 20px;
        padding-top: 80px;
        padding-right: 80px;

        @media (max-width: 767px) {
            padding-right: 0px;
            padding-inline: 12px;
            padding-top: 0;
        }

        @include ar {
            padding-left: 80px;
            padding-right: 0;
        }

        #map {
            width: 100%;
            height: 800px;
            border-radius: 6px;

            @media (max-width: 767px) {
                height: 400px;
            }
        }

        .map-img {
            width: 91%;
            margin-top: 3vw;
        }
    }
}
</style>