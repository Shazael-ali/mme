<script setup lang="ts">
import { api } from '@/lib/api';
import { onMounted, ref } from 'vue';
import { defineProps } from "vue";

const props = defineProps({
   lang:{type:String , required : true }
});

const branches = ref<any>([]);
const fetchbranches = () => {
    let apiUrl = `/branches?expand=local&sort=position,local.titl&lang=${props.lang}`;
    api().get(apiUrl).then(({ data }: any) => {
        branches.value = data;
        console.log(branches.value);
    });
};
onMounted(() => {
    fetchbranches();
});
</script>
<template>

</template>
<style scoped lang="scss">
    
</style>