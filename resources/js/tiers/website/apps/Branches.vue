<script setup lang="ts">
import { onMounted, ref } from 'vue';

const selectElement = ref<HTMLSelectElement | null>(null);
const stateSelected = ref<HTMLSelectElement | null>(null);
const brancheOptions = ref<HTMLOptionElement[]>([]);
const branchData = ref<HTMLDivElement[]>([]);

onMounted(() => {
  selectElement.value = document.querySelector('.selectbranche');
  stateSelected.value = document.querySelector('.selectbranches2');
  if (stateSelected.value) {
    brancheOptions.value = Array.from(stateSelected.value.querySelectorAll('.branche'));
  }
  branchData.value = Array.from(document.querySelectorAll('.branch-data'));

  hideAllBranchData();

  if (selectElement.value) {
    selectElement.value.addEventListener('change', (event) => {
      if (selectElement.value && stateSelected.value) {
        const selectedOption = selectElement.value.options[selectElement.value.selectedIndex];
        stateSelected.value.id = selectedOption.id;
        filterBrancheOptions(selectedOption.id);
        hideAllBranchData(); 
      }
    });
  } else {
  }

  if (stateSelected.value) {
    stateSelected.value.addEventListener('change', (event) => {
      if (stateSelected.value) {
        const selectedBranchId = stateSelected.value.value;
        filterBranchData(selectedBranchId);
      }
    });
  }
});

const filterBrancheOptions = (selectedOptionId: string) => {
  brancheOptions.value.forEach((option) => {
    if (option.id != selectedOptionId) {
      option.style.display = 'none';
    } else {
      option.style.display = 'block';
    }
  });
};

const filterBranchData = (selectedBranchId: string) => {
  branchData.value.forEach((div) => {
    if (div.dataset.id === selectedBranchId) {
      div.style.display = 'block';
    } else {
      div.style.display = 'none';
    }
  });
};

const hideAllBranchData = () => {
  branchData.value.forEach((div) => {
    div.style.display = 'none';
  });
};
</script>

<template>
 
</template>