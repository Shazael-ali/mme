<script setup lang="ts">
import { api } from '@/lib/api';
import { onMounted, ref } from 'vue';
import { defineProps } from "vue";
import { language } from "@/lib/metadata";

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

const searchInput = ref('');
const searchResultBranches = ref<any>([]);
const filteredBranches = ref<any>([]);

const searchBranches = (event: Event) => {
    const input = event.target as HTMLInputElement;
    searchInput.value = input.value;
    if (searchInput.value) {
        searchResultBranches.value = filteredBranches.value.filter((branch: any) =>
            branch.local.title.toLowerCase().includes(searchInput.value.toLowerCase())
        );
    } else {
        searchResultBranches.value = filteredBranches.value;
    }
};
</script>
<template>
    <div class="location-search">
        <input type="text" @input="searchBranches($event)" class="location-search-input" placeholder="Search">
    </div>
</template>
<style scoped lang="scss">
.location-search {
    margin-bottom: 35px;
    text-align: center;

    .location-search-input {
        border: 2px solid #FEDC00;
        border-radius: 45px;
        width: 26vw;
        max-width: 400px;
        height: 58px;
        color: #1D1D1B;
        padding-inline: 22px;

        &:focus {
            outline: none;
            border: 2px solid #FEDC00;
        }
    }
}
</style>