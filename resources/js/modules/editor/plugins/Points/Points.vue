<script setup lang="ts">
import { createModel } from "@/modules/form/hooks/model";
import { onUnmounted } from "vue";
import { PointsModel } from "./points-model";
import TextInput from "@/modules/form/components/TextInput.vue";
import StringInput from "@/modules/form/components/StringInput.vue";
import ImageInput from "@/modules/upload/components/form/ImageInput.vue";
import RepeaterInput from "@/modules/form/components/RepeaterInput.vue";
import EditableInput from "@/modules/form/components/EditableInput.vue";
import { keypress } from '../../../../lib/helper/html';

type Props = {
  data?: any;
};

const { data = {} } = defineProps<Props>();

const [model, newModel, destroyModel] = createModel(PointsModel);

newModel(data);

defineExpose({
  validate: () => model.value?.validate(),
  form: () => model.value?.data,
  messages: () => model.value?.errors,
});

onUnmounted(() => {
  destroyModel();
});
</script>
<template>
  <div v-if="model" class="row py-4 m-3 border">
    <div class="col-md-12">
      <div>
        <StringInput :field="model.header" @keydown.enter.stop />
      </div>
    </div>
    <div class="col-md-12">
      <RepeaterInput :field="model.list" :layout="[
        [
          {
            name: 'bulletpoint',
            type: 'text',
            label:'Bullet Point Content'
          }
        ]
      ]" @keydown.enter.stop />
    </div>
  </div>
</template>
