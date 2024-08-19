<script setup lang="ts">
import { api } from "@/lib/api";
import { translate } from "@/lib/metadata";
import { successToast } from "@/modules/bootstrap/lib/toast";
import PhoneInput from "@/modules/form/components/PhoneInput.vue";
import StringInput from "@/modules/form/components/StringInput.vue";
import { createModel } from "@/modules/form/hooks/model";
import { Field } from "@/modules/form/lib/field";
import { Model } from "@/modules/form/lib/model";
import { EmailRule } from "@/modules/form/rules/email";
import { RequiredRule } from "@/modules/form/rules/required";
import { StringRule } from "@/modules/form/rules/string";
import { nextTick, onMounted, onUnmounted } from "vue";

class email extends Model {

get name(): Field {
  return this.field('name', translate('Name'), this.initData?.name ?? "");
}

get email(): Field {
return this.field('email', translate('Email'), this.initData?.email ?? "");
}

get mobile(): Field {
  return this.field('mobile', translate('Mobile'), this.initData?.mobile ?? "");
}

get msg(): Field {
  return this.field('message', translate('Message'), this.initData?.msg ?? "");
}

get rules(): any[] {
  return [
    [[this.name, this.email,this.mobile,this.msg], StringRule],
    [[this.name, this.email,this.mobile ], RequiredRule],
    [[this.email], EmailRule]
  ];
}
}

const [model, newModel, destroyModel] = createModel<email>(email);

const send = () => {
  model.value?.validate().then((valid) => {
    if(valid){
      console.log(model.value?.data);
      const formData = { ...model.value?.data }; 
      api().post('/form/send-form', {formData}).then((res) => {console.log(res)
        successToast(translate('Message Sended'));
        destroyModel();
        nextTick(() => {
        newModel();
        });
      });
    }
  });
};

onMounted(() => {
  newModel();
})

onUnmounted(() => {
  destroyModel();
})

</script>
<template>
 <div>
  <h1 class="formh1">
    
  </h1>
  <form v-if="model" @submit.prevent="send" class="">
    <div class="mb-4">
      <StringInput :field="model.name" class="" />
    </div>
    <div class="mb-4">
      <StringInput :field="model.email" class="" />
    </div>
    <div class="mb-4">
      <PhoneInput :field="model.mobile" class="" default-country="lb"
      defaultCallingCode="961"/>
    </div>
    <div class="mb-4 ">
      <Stringyouss :field="model.msg" :inputClass="' msg'" :rows="10"/>
    </div>
    <button type="submit" class="sub-contact">
        SEND MESSAGE 
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="9" viewBox="0 0 13 9" fill="none">
          <path
            d="M12.3536 4.85355C12.5488 4.65829 12.5488 4.34171 12.3536 4.14645L9.17157 0.964466C8.97631 0.769204 8.65973 0.769204 8.46447 0.964466C8.2692 1.15973 8.2692 1.47631 8.46447 1.67157L11.2929 4.5L8.46447 7.32843C8.2692 7.52369 8.2692 7.84027 8.46447 8.03553C8.65973 8.2308 8.97631 8.2308 9.17157 8.03553L12.3536 4.85355ZM0 5L12 5V4L0 4L0 5Z"
            fill="white" />
        </svg>
    </button>
  </form>
 </div>
</template>
<style scoped lang="scss">
 
</style>

