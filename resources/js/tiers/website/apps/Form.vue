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
            [[this.fname, this.email, this.message], StringRule],
            [
                [this.fname, this.email, this.message, this.phone],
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
            console.log('Sending formData:', formData);
            api()
                .post("/form/send-form", { formData })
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
    <form v-if="model" @submit.prevent="send" class="contact-form-vue row">
        <StringInput :field="model.fname" :class="'name'" id="name-in">
        </StringInput>

        <StringInput :field="model.phone" :class="'number'" id="phone-in">
        </StringInput>


        <StringInput :field="model.email" :class="'mail'" id="email-in">
        </StringInput>


        <TextInput :field="model.message" :class="'message'" id="msg-in">
        </TextInput>

        <RecaptchaInput :field="model.recap">
        </RecaptchaInput>

        <Button type="submit" id="btn-in" color="primary" class="submit" spinner-color="light" ref="button">
            {{ translate("Send") }}
            <svg width="12" height="12" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                <line x1="1.51921" y1="9.86192" x2="7.49634" y2="3.8848" stroke="#086531" stroke-width="2" />
                <path d="M1 3.70819L7.57945 3.70818L7.57945 10.2876" stroke="#086531" stroke-width="2" />
            </svg>
        </Button>
    </form>
</template>
<style scoped lang="scss">
@import "@scss/bootstrap";

.contact-form-vue {
    row-gap: 32px;
    .field-wrapper {
        &.field-wrapper-fname,
        &.field-wrapper-phone {
            width: 50%;
        }
        :deep(.form-label) {
            display: none !important;
        }
    }

    .submit {
        color: #086531;
        font-weight: 700;
        font-family: "Poppins", sans-serif;
        background-color: transparent;
        font-size: 14px;
        display: flex;
        align-items: baseline;
        gap: 4px;
        padding: 0px;
        border: 0;
        justify-content: start;
        padding-inline: 12px;
        position: relative;
        &::before{
            content: '';
            position: absolute;
            height: 3px;
            background-color: #086531;
            width: 28px;
            top: -7px;
            left: 12px;
        }
        &:hover{
            color: black;
        }
    }
}
</style>
