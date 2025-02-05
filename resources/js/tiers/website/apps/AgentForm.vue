<script setup lang="ts">
import Button from "@/modules/bootstrap/components/Button.vue";
import StringInput from "@/modules/form/components/StringInput.vue";
import PhoneInput from "@/modules/form/components/PhoneInput.vue";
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
    get recap(): Field {
        return this.field("recap", translate("Recap"), this.initData?.recap ?? "");
    }
    get rules(): any[] {
        return [
            [
                [this.fname, this.lname, this.email],
                StringRule
            ],
            [
                [this.fname, this.lname, this.email],
                RequiredRule,
            ],
            [[this.email], EmailRule],
           // [[this.phone], PhoneRule],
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
                .post("/form/send-agent-form", { formData })
                .then((res) => {
                    console.log('Response:', res);
                    successToast(translate("Sended"));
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
    <div class="container form-agent-container">
        <h1 class="form-agent-h1">{{ props.header }}</h1>
        <p class="form-agent-p">{{ props.text }}</p>
        <form v-if="model" @submit.prevent="send" class="agent-form-vue row">
            <div class="agent-row">
                <StringInput :field="model.fname" class="agent-name" id="name-in">
                </StringInput>

                <StringInput :field="model.lname" class="agent-name" id="name-in">
                </StringInput>
            </div>

            <div class="agent-row">
                <StringInput :field="model.email" class="agent-mail" id="email-in">
                </StringInput>

                <PhoneInput :field="model.phone" class="agent-number" id="phone-in" defaultCountry="lb" defaultCallingCode="961">
                </PhoneInput>
            </div>

            <RecaptchaInput :field="model.recap" class="agent-recap">
            </RecaptchaInput>

            <Button type="submit" id="btn-in" color="primary" class="agent-submit col-12" spinner-color="light"
                ref="button">
                {{ translate("Submit") }}
            </Button>
        </form>
    </div>
</template>
<style lang="scss">
@import "@scss/bootstrap";

.form-agent-container {
    width: 92%;
    max-width: 1300px;
    margin-inline: auto;
    background-color: white;
    border-radius: 24px;
    position: relative;
    margin-top: -250px;
    padding-inline: 138px;
    padding-block: 32px;
    box-shadow: 0 4px 16px #c8c8cd7a;

    @media (max-width: 1200px) {
        padding-inline: 40px
    }

    .form-agent-h1 {
        color: #1d1d1b;
        font-family: Museo700normal;
        font-size: 32px;
        text-align: center;
    }

    .form-agent-p {
        color: #1d1d1b;
        font-family: Museo300normal;
        margin-bottom: 0;
        text-align: center;
        font-size: 16px;
    }

    .agent-form-vue {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        width: 100%;
        margin-inline: auto;
        margin-top: 10px;

        div.field-wrapper {
            padding-inline: 0;
            width: 50%;
        }
        div.agent-recap{
            background-color: #1d1d1b !important;
        }
        div.agent-row {
            padding-inline: 0;
            display: flex;
            gap: 12px;
            @media (max-width: 991px) {
                flex-wrap: wrap;
            }
            div.agent-name {
                width: 50%;

                @media (max-width: 991px) {
                    width: 100%;
                }

                div.field-wrapper {
                    width: 50%;

                    @media (max-width: 991px) {
                        width: 100%;
                    }
                }
            }

            div.agent-mail {
                width: 50%;

                @media (max-width: 991px) {
                    width: 100%;
                }

                div.field-wrapper {
                    width: 50%;

                    @media (max-width: 991px) {
                        width: 100%;
                    }
                }
            }

            div.agent-number {
                width: 50%;

                @media (max-width: 991px) {
                    width: 100%;
                }

                div.field-wrapper {
                    width: 50%;

                    @media (max-width: 991px) {
                        width: 100%;
                    }
                }
            }
        }

        div.field-wrapper-recap {
            width: fit-content;
            margin-inline: auto;
            .input-group {
                @media(max-width: 991px) {
                    transform: scale(0.8);
                    justify-content: center;
                }
            }
        }

        button.agent-submit {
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
            width: 100%;
            height: 52px;
            font-weight: 500;
            margin-left: 0;
            border: 0;
            font-size: 20px;
            margin-inline: auto;
        }
    }
}</style>