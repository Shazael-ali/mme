<script setup lang="ts">
const props = defineProps({
  text: { type: String, required: true },
  section: { type: String, required: true },
});

const ScrollToForm = () => {
  const Section = document.getElementById(props.section);
  //console.log('hon section',Section);
  if (Section) {
    const windowHeight = window.innerHeight;
    const elementRect = Section.getBoundingClientRect();
    const absoluteElementTop = window.pageYOffset + elementRect.top;
    const middle = absoluteElementTop - (elementRect.height / 3);

    window.scrollTo({
      top: middle,
      behavior: "smooth"
    });
  }
};

</script>
<template>
  <button class="apply-btn-scroll" @click="ScrollToForm">
    {{ props.text }}
  </button>
</template>
<style scoped lang="scss">
.apply-btn-scroll {
  @media (max-width: 991px) {
    width: fit-content;
    margin-inline: auto;
    padding-inline: 6px;
    border-radius: 7px;
    font-size: 12px;
  }

  background-color: #ffd500;
  color: #1d1d1b;
  border-radius: 5px;
  width: fit-content;
  height: fit-content;
  border: 0;
  font-size: 16px;
  font-family: Museo700normal;
  text-decoration: none;
  padding-block: 6px;
  padding-inline: 40px;
}
</style>