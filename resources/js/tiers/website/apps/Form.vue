<script setup lang="ts">
import Button from "@/modules/bootstrap/components/Button.vue";
import StringInput from "@/modules/form/components/StringInput.vue";
import RecaptchaInput from "@/modules/form/components/RecaptchaInput.vue";
import TextInput from "@/modules/form/components/TextInput.vue";
import { createModel } from "@/modules/form/hooks/model";
import { Field } from "@/modules/form/lib/field";
import { Model } from "@/modules/form/lib/model";
import { RequiredRule } from "@/modules/form/rules/required";
import { StringRule } from "@/modules/form/rules/string";
import { EmailRule } from "@/modules/form/rules/email";
import { nextTick, onMounted, onUnmounted } from "vue";
import { api } from "@/lib/api";
import { translate } from "@/lib/metadata";
import { successToast } from "@/modules/bootstrap/lib/toast";
import { PhoneRule } from "@/modules/form/rules/phone";
import { defineProps } from "vue";

const props = defineProps({
  header: { type: String, required: true },
  text: { type: String, required: true },
  contact: { type: Boolean, default: false },
});
class email extends Model {
  get fname(): Field {
    return this.field(
      "fname",
      translate("First Name"),
      this.initData?.name ?? ""
    );
  }
  get lname(): Field {
    return this.field(
      "lname",
      translate("Last Name"),
      this.initData?.name ?? ""
    );
  }
  get phone(): Field {
    return this.field("phone", translate("Phone"), this.initData?.phone ?? "");
  }
  get email(): Field {
    return this.field("email", translate("Email"), this.initData?.email ?? "");
  }
  get message(): Field {
    return this.field(
      "message",
      translate("Message"),
      this.initData?.message ?? ""
    );
  }
  get recap(): Field {
    return this.field("recap", translate("Recap"), this.initData?.recap ?? "");
  }
  get rules(): any[] {
    return [
      [[this.fname, this.lname, this.email, this.message], StringRule],
      [
        [this.fname, this.lname, this.email, this.message, this.phone],
        RequiredRule,
      ],
      [[this.email], EmailRule],
      [[this.phone], PhoneRule],
    ];
  }
}

const [model, newModel, destroyModel] = createModel<email>(email);

const send = () => {
  model.value?.validate().then((valid) => {
    if (valid) {
      const formData = { ...model.value?.data };
      //console.log('Sending formData:', formData); 
      api()
        .post("/form/send-form", { formData })
        .then((res) => {
          //console.log('Response:', res); 
          successToast(translate("Message Sended"));
          destroyModel();
          nextTick(() => {
            newModel();
          });
        })
        .catch(error => {
          console.error('Error:', error); 
        });
    }
  });
};

onMounted(() => {
  newModel();
});

onUnmounted(() => {
  destroyModel();
});
</script>
<template>
  <h1 class="formh1">{{ props.header }}</h1>
  <p class="formp">{{ props.text }}</p>
  <form v-if="model" @submit.prevent="send" class="contact-form-vue row" :class="{ 'has-contact': props.contact }">
    <StringInput :field="model.fname" :class="'name col-lg-6 col-12'" id="name-in">
    </StringInput>

    <StringInput :field="model.lname" :class="'name col-lg-6 col-12'" id="name-in">
    </StringInput>

    <StringInput :field="model.phone" :class="[
      'number',
      props.contact ? 'col-lg-6 col-12' : 'col-12'
    ]" id="phone-in">
    </StringInput>


    <StringInput :field="model.email" :class="[
      'mail',
      props.contact ? 'col-lg-6 col-12' : 'col-12'
    ]" id="email-in">
    </StringInput>


    <TextInput :field="model.message" :class="'message col-12'" id="msg-in">
    </TextInput>

    <RecaptchaInput :field="model.recap">
    </RecaptchaInput>

    <Button type="submit" id="btn-in" color="primary" class="submit col-12" spinner-color="light" ref="button">
      {{ translate("Submit") }}
    </Button>
  </form>
</template>
<style lang="scss">
@import "@scss/bootstrap";

.input-group {
  >.form-control {
    border: 0;
    border: 1px #dcdcdc solid;
    border-radius: 6px;
    font-size: 19px;
    padding-inline: 20px;
    padding-block: 14px;

    &::placeholder {
      color: #bdbdbd;
    }
  }
}

.contact-form-vue {
  &.has-contact {

    .field-wrapper-phone,
    .field-wrapper-email {
      width: 50%;
    }

    button#btn-in {
      width: calc(100% - 24px);
    }
  }
}

.formh1 {
  @media (max-width: 767px) {
    text-align: center;
    display: -webkit-box;
    overflow-y: hidden;
  }

  font-size: 32px;
  color: #1d1d1b;
  font-family: Museo700normal;
}

.formp {
  @media (max-width: 767px) {
    text-align: center;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow-y: hidden;
  }

  font-size: 18px;
  color: #1d1d1b;
  font-family: Museo300normal;

}

label.form-label {
  height: 0;
  overflow: hidden;
}

textarea#msg-in {
  height: 145px;
}

textarea#phone-in {
  @include ar {
    direction: ltr;
  }
}

textarea#email-in {
  @include ar {
    direction: ltr;
  }
}

.field-wrapper {
  @media (max-width: 767px) {
    width: 100% !important;
  }

  margin: auto;
}

.field-wrapper-fname {
  width: 50%;
}

.field-wrapper-lname {
  width: 50%;
}

.field-wrapper-recap {
  margin-top: 24px;
}

button#btn-in {
  @media (max-width: 767px) {
    width: fit-content;
    margin-inline: auto;
    padding-inline: 53px;
    border-radius: 10px;
  }

  background-color: #ffd500;
  color: #1d1d1b;
  margin-top: 32px;
  border-radius: 3px;
  width: 200px;
  height: 52px;
  font-weight: 500;
  margin-left: 0;
  border: 0;
  font-size: 20px;
  margin-inline: auto;
}</style>
