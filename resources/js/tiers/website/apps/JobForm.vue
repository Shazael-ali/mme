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
import FileInput from "@/modules/upload/components/form/FileInput-Youss.vue";
import { nextTick, onMounted, onUnmounted } from "vue";
import { api } from "@/lib/api";
import { translate } from "@/lib/metadata";
import { successToast } from "@/modules/bootstrap/lib/toast";
import { PhoneRule } from "@/modules/form/rules/phone-job-form";
import { defineProps } from "vue";
import StringInputAr from "@/modules/form/components/StringInputAr.vue";

const props = defineProps({
    header: { type: String, required: true },
    text: { type: String, required: true },
    submit: { type: String, required: true },
    jobName: { type: String, required: true },
    jobId: { type: Number, required: true },
    lang: { type: String, required: false },
});

class email extends Model {
    get fname(): Field {
        return this.field("fname", translate("Full Name"), this.initData?.name ?? "");
    }
    get phone(): Field {
        return this.field("phone", translate("Phone"), this.initData?.phone ?? "");
    }
    get email(): Field {
        return this.field("email", translate("Email"), this.initData?.email ?? "");
    }
    get cv(): Field {
        return this.field('cv', translate('Upload CV'), this.initData?.cv ?? "");
    }
    get letter(): Field {
        return this.field("letter", translate("Letter Of Motivation"), this.initData?.message ?? "");
    }
    get recap(): Field {
        return this.field("recap", translate("Recap"), this.initData?.recap ?? "");
    }
    get rules(): any[] {
        return [
            [[this.fname, this.email, this.letter], StringRule],
            [[this.fname, this.email, this.cv, this.phone], RequiredRule,],
            [[this.email], EmailRule],
            [[this.phone], PhoneRule],
        ];
    }
}

const [model, newModel, destroyModel] = createModel<email>(email);

const send = () => {
    model.value?.validate().then((valid) => {
        if (valid) {
            const formData = { ...model.value?.data, jobname: props.jobName, jobid: props.jobId };
            //console.log('Sending formData:', formData); 
            api()
                .post("/form/send-job-form", { formData })
                .then((res) => {
                    //console.log('Response:', res); 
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
    <div class="job-form-cont container">
        <h1 class="job-form-h1">{{ props.header }}</h1>
        <p class="job-form-p">{{ props.text }}</p>
        <form v-if="model" @submit.prevent="send" class="job-form-vue row">
            <div class="job-form-row row">
                <div class="col-lg-4 col-12">
                    <StringInputAr :field="model.fname" :lang="$props.lang" class='name-job-form'>
                    </StringInputAr>
                </div>

                <div class="col-lg-4 col-12">
                    <StringInputAr :field="model.email" :lang="$props.lang" class='mail-job-form'>
                    </StringInputAr>
                </div>

                <div class="col-lg-4 col-12">
                    <StringInputAr :field="model.phone" :lang="$props.lang" :phone="true" class='number-job-form'>
                    </StringInputAr>
                </div>
            </div>

            <FileInput :field="model.cv" class='cv-job-form' accept="application/pdf" />

            <TextInput :field="model.letter" class='letter-job-form col-12'>
            </TextInput>

            <RecaptchaInput :field="model.recap" class='recap-job-form'>
            </RecaptchaInput>

            <Button type="submit" id="btn-in" color="primary" class="job-submit col-12" spinner-color="light" ref="button">
                {{ props.submit }}
            </Button>
        </form>
    </div>
</template>
<style lang="scss">
@import "@scss/bootstrap";

.job-form-cont {
    width: 70%;
    max-width: 1300px;
    margin-inline: auto;
    background-color: #fff;
    border-radius: 24px;
    padding-inline: 38px;
    padding-block: 28px;
    box-shadow: 0 4px 16px #c8c8cd;
    margin-block: 38px;
    @media (max-width: 991px) {
        width: 90%;
    }
    .job-form-h1 {
        color: #1d1d1b;
        font-family: Museo700normal;
        font-size: 28px;
        @media (max-width: 767px) {
            font-size: 24px;
        }
    }

    .job-form-p {
        color: #1d1d1b;
        font-family: Museo500normal;
        margin-bottom: 0;
        font-size: 16px;
    }

    .job-form-vue {
        .job-form-row {
            display: flex;
            justify-content: space-between;
            width: 100%;
            margin-inline: auto;
            //gap: 8px;
            padding-inline: 0;

            div.field-wrapper-fname {
                width: 100%;
            }
        }

        .field-wrapper-cv {
            width: 100%;

            .input-group {
                .select-file-component {
                    width: 100%;

                    .file-input {
                        .add-btn {
                            //font-family: Museo500normal;
                            color: rgb(20 20 20 / 39%);
                        }
                    }
                }
            }
        }

        div.field-wrapper-letter {
            .input-group {
                height: 200px;
            }
        }

        div.field-wrapper-recap {
            width: 100%;
            margin-inline: auto;
            .input-group {
                @media(max-width: 991px) {
                    transform: scale(0.8);
                    justify-content: center;
                }
            }
        }

        button.job-submit {
            @media (max-width: 767px) {
                width: fit-content;
                margin-inline: auto;
                padding-inline: 53px;
                border-radius: 10px;
                height: 43px; 
                font-size: 15px;
            }

            background-color: #ffd500;
            color: #1d1d1b;
            margin-top: 32px;
            border-radius: 7px;
            width: fit-content;
            height: 52px;
            font-weight: 500;
            margin-left: 0;
            border: 0;
            font-size: 18px;
            margin-inline: 12px;
            padding-inline: 15px;
        }
    }

}</style>
