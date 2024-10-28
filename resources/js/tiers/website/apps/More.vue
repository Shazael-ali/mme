
<script setup lang="ts">
import { ref, computed , onMounted} from 'vue';

const props = defineProps({
  text: {
    type: String,
    required: true
  },
  nb: {
    type: Number,
    required: true
  },
  color : {
    type : String , 
    required : false  
  }
});

const isExpanded = ref(false);
const showMoreButton = ref<HTMLSpanElement | null>(null);

const formatDescription = (description: string | undefined) => {
  if (!description) return '';
  return description.replace(/\/nextline\//g, '<br>');
};

const truncatedText = computed(() => {
  let formattedText = formatDescription(props.text);
  if (isExpanded.value) {
    return formattedText;
  }
  return formattedText.length > props.nb
    ? formattedText.slice(0, props.nb) + '... '
    : formattedText;
});

const toggleExpand = () => {
  isExpanded.value = !isExpanded.value;
};
const colorChange = () => {
    if(props.color && showMoreButton.value ){
        showMoreButton.value.style.color = props.color;
    }
}
onMounted(() => {
    colorChange();
})
</script>

<template>
  <div style="padding: 0;">
    <span v-html="truncatedText"></span>
    <span 
      v-if="text.length > nb" 
      @click="toggleExpand" 
      class="show-more-button" 
      ref="showMoreButton">
      {{ isExpanded ? '  .show less' : '  show more' }}
    </span>
  </div>
</template>

<style lang="scss">
.show-more-button {
  cursor: pointer;
  color: rgb(0, 0, 0);
  p {
    cursor: pointer;
  }
}
</style>
