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

class email extends Model {
    get fname(): Field {
        return this.field(
            "fname",
            translate("Full Name"),
            this.initData?.name ?? ""
        );
    }
    get phone(): Field {
        return this.field("phone", translate("Phone"), this.initData?.phone ?? "");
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
            [[this.fname, this.message], StringRule],
            [[this.fname, this.message, this.phone], RequiredRule,],
            [[this.phone], PhoneRule],
        ];
    }
}

const [model, newModel, destroyModel] = createModel<email>(email);

const send = () => {
    model.value?.validate().then((valid) => {
        if (valid) {
            const formData = { ...model.value?.data };
            console.log('Sending formData:', formData);
            api()
                .post("/form/send-faq", { formData })
                .then((res) => {
                    console.log('Response:', res);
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
    <form v-if="model" @submit.prevent="send" class="faq-form-vue row">
        <StringInput :field="model.fname" :class="'name col-lg-6 col-12'" id="name-in">
        </StringInput>

        <StringInput :field="model.phone" class="number col-12" id="phone-in">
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
<style scoped lang="scss">
.faq-form-vue {
    padding-inline: 19px;
    padding-bottom: 12px;

    .field-wrapper-fname {
        width: 100%;
    }

    .input-group {
        >.form-control {
            border: 0;
            border: 1px #dcdcdc solid;
            border-radius: 6px;
            font-size: 14px;
            padding-inline: 20px;
            padding-block: 14px;

            &::placeholder {
                color: #bdbdbd;
            }
        }
    }

    button#btn-in {
        @media (max-width: 767px) {
            width: fit-content;
            margin-inline: auto;
            padding-inline: 53px;
            border-radius: 10px;
        }

        font-size: 15px;
        background-color: #ffd500;
        color: #1d1d1b;
        margin-top: 32px;
        border-radius: 3px;
        width: 145px;
        height: 42px;
        font-weight: 500;
        margin-left: 0;
        border: 0;
        font-size: 20px;
        margin-inline: auto;
    }
}
</style>