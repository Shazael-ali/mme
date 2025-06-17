<script setup lang="ts">
import { fileExtension, fileName } from "@/lib/helper/functions";
import { formatBytes } from "@/lib/helper/strings";
import FieldWrapper, {
  type GroupSlots,
} from "@/modules/form/components/base/FieldWrapper.vue";
import type { Field } from "@/modules/form/lib/field";
import { computed, ref } from "vue";

defineOptions({
  inheritAttrs: false,
});

type Props = {
  field: Field;
  noLabel?: boolean;
};
const { field, noLabel = false } = defineProps<Props>();

const fileInfo = ref<File>();

const displayInfo = computed(() =>
  fileInfo.value
    ? /*html*/ `
  <div class=""></div>
`
    : "Select Certification File"
);

const loadCertification = (event: any) => {
  const [file] = event.target.files;
  fileInfo.value = file ?? null;
  if (file) {
    const reader = new FileReader();
    reader.onloadend = async () => {
      const data = reader.result?.toString();
      field.update(data);
    };
    reader.readAsText(file);
  } else {
    field.update("");
  }
};

defineSlots<GroupSlots>();
</script>
<template>
  <div class="certificate-input-component">
    <FieldWrapper :field="field" :no-label="noLabel">
      <template v-for="(_, slot) in $slots" v-slot:[slot]="scope">
        <slot :name="slot" v-bind="{ ...scope }" />
      </template>
      <template #="{ id }">
        <label :for="id" class="file-label form-control" v-bind="$attrs">
          <input type="file" :id="id" accept=".mme" @change="loadCertification" />
          <div class="input-display">
            <template v-if="fileInfo">
              <div class="file">
                <span class="name">{{ fileName(fileInfo) }}</span>
                <span class="dot">.</span>
                <span class="extension">{{ fileExtension(fileInfo) }}</span>
              </div>
              <div class="size">{{ formatBytes(fileInfo.size) }}</div>
            </template>
            <template v-else>Select Certification File</template>
          </div>
        </label>
      </template>
    </FieldWrapper>
  </div>
</template>
<style scoped lang="scss">
@import "@scss/bootstrap";

.certificate-input-component {
  position: relative;

  .file-label {
    position: relative;
    overflow: hidden;
    flex: auto;
    display: flex;
    flex-direction: row;
    cursor: pointer;

    input {
      position: absolute;
      transform: translateX(-100vw);
    }

    .input-display {
      position: relative;
      width: 100%;
      flex: auto;
      display: flex;
      flex-direction: row;
      align-items: center;
      justify-content: space-between;

      .file {
        .name {
          font-weight: bold;
          color: $white;
        }

        .dot {
          color: $primary;
        }

        .extension {
          color: $success;
        }
      }

      .size {
        font-size: 14px;
      }
    }
  }
}
</style>
