<script setup lang="ts">
import { api } from '@/lib/api';
import { onMounted, ref, watch } from 'vue';
import { defineProps } from "vue";
import { translate } from "@/lib/metadata";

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

const branches = ref<any>([]);
const filteredBranches = ref<any>([]);
const selectedCity = ref('');
const selectedBranch = ref('');
const map = ref<google.maps.Map | null>(null);
const markers = ref<google.maps.Marker[]>([]);
const isProcessingFilter = ref(false);


const cityCoordinates: { [key: string]: { lat: number, lng: number, zoom: number } } = {

    default: { lat: 33.8547, lng: 35.8623, zoom: 8 },

    beirut: { lat: 33.8938, lng: 35.5018, zoom: 12 },

    mount: { lat: 33.8101, lng: 35.5973, zoom: 10 },

    north: { lat: 34.4381, lng: 35.8308, zoom: 10 },

    south: { lat: 33.2721, lng: 35.2033, zoom: 10 },

    bekaa: { lat: 33.8463, lng: 35.9019, zoom: 10 },

    nabatieh: { lat: 33.3772, lng: 35.4838, zoom: 10 },

    akkar: { lat: 34.5440, lng: 36.0798, zoom: 10 },

    baalbek: { lat: 34.0047, lng: 36.2110, zoom: 10 },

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

        mapTypeControl: false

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


    console.log('Creating markers for', filteredBranches.value.length, 'branches');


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

                title: branch.local.title

            });

            marker.addListener('click', () => {

                selectedBranch.value = branch.id;

                const branchSelect = document.querySelector('.selectbranche') as HTMLSelectElement;

                if (branchSelect) {

                    branchSelect.value = branch.id;

                }

                showBranchInfo(branch);

            });

            markers.value.push(marker);

        }

    });

};
const filterBranches = (event: Event) => {
    const target = event.target as HTMLSelectElement;
    const selectedCityId = target.value;
    selectedCity.value = selectedCityId;

    selectedBranch.value = '';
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

    const branchSelect = document.querySelector('.selectbranche') as HTMLSelectElement;
    if (branchSelect) {
        branchSelect.value = 'default';
    }
};
const showBranchInfo = (branch: any) => {

    const showArea: HTMLElement | null = document.getElementById('branche');
    const header: HTMLElement | null = document.getElementById('branch-h4');
    if (showArea) {
        if (header) {
            header.style.opacity = '1';
        }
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

            title: selectedBranch.local.title

        });

        markers.value.push(marker);

        if (map.value) {

            map.value.setCenter(position);

            map.value.setZoom(15);

        }

    }

};
const showBranche = (event: Event) => {
    const target = event.target as HTMLSelectElement;
    const selectedBranchId = target.value;

    if (selectedBranchId === 'default') {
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

        const brancheArea = document.getElementById('branche');
        const header: HTMLElement | null = document.getElementById('branch-h4');
        if (brancheArea) {
            brancheArea.style.display = 'none';
        }
        if (header) {
            header.style.opacity = '0';
        }
        return;
    }

    const selectedBranchObj = branches.value.find((branch: any) => branch.id == selectedBranchId);
    if (selectedBranchObj) {
        showBranchInfo(selectedBranchObj);
        if (map.value && selectedBranchObj.attrs.latitude && selectedBranchObj.attrs.longitude) {
            const position = {
                lat: parseFloat(selectedBranchObj.attrs.latitude),
                lng: parseFloat(selectedBranchObj.attrs.longitude)
            };
            map.value.setCenter(position);
            map.value.setZoom(15);
        }
    }
};
onMounted(() => {

    fetchBranches();

});
watch(filteredBranches, () => {

    if (!isProcessingFilter.value) {

        createMarkers();

    }

}, { deep: true });

</script>

<template>
    <div class="map-sec row">

        <div class="form-location-col col-6">

            <h2 class="form-location-h2">

                {{ props.excerpt }}

            </h2>

            <div class='locations'>

                <h4 class="branches_v2-h4">{{ props.sSelect }}</h4>

                <select class='selectcity' @change="filterBranches">


                    <option id='default' value="default">
                        {{ props.defaultc}}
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

                <h4 class="branches_v2-h4">{{ props.bSelect }}</h4>
                <select class='selectbranche' @change="showBranche">
                    <option id='default-branche' value="default">
                        {{ props.defaultb }}
                    </option>
                    <option v-for="branch in filteredBranches" :key="branch.id" :value="branch.id">
                        {{ branch.local.title }}
                    </option>
                </select>

                <h4 class="branches_details-h4" id="branch-h4"> {{ props.rSelect }}</h4>
                <div class="branche" id="branche">
                    <img src="" alt="Branche Image" loading="eager" class="branche-img">
                    <div class="data-line">
                        <div class="svg-data">
                            <svg width="18" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            </svg>
                        </div>
                        <div class="data-location">
                        </div>
                    </div>
                    <div class="data-line">
                        <div class="svg-data">
                            <svg width="18" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            </svg>
                        </div>
                        <div class="data-email">
                        </div>
                    </div>
                    <div class="data-line">
                        <div class="svg-data">
                            <svg width="18" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            </svg>
                        </div>
                        <div class="data-phone">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="map-col col-6">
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

    .form-location-col {
        padding-top: 80px;
        padding-left: 80px;

        @include ar {
            padding-right: 80px;
            padding-left: unset;
        }

        .form-location-h2 {
            font-size: 26px;
            font-weight: 600;
            font-family: Museo500normal;
            color: #1D1D1B;
            margin-bottom: 42px;
        }

        .locations {

            .branches_v2-h4 {
                font-size: 17px;
                color: #1D1D1B;
                font-family: Museo500normal;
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

                @include ar {
                    background-position: left 0.5rem center;
                }

                &:focus {
                    outline: none;
                    border-color: transparent;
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

            .branches_details-h4 {
                opacity: 0;
                font-size: 17px;
            }
        }
    }

    .map-col {
        margin-bottom: 20px;
        padding-top: 80px;
        padding-right: 80px;

        #map {
            width: 100%;
            height: 800px;
            border-radius: 6px;
        }

        .map-img {
            width: 91%;
            margin-top: 3vw;
        }
    }
}
</style>