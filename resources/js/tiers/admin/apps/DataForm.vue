<script setup lang="ts">
import { metadata, translate } from "@/lib/metadata";
import Crud from "@/modules/crud/components/Crud-youss.vue";
import { createFields, fetch } from "@/modules/crud/lib/crud";
import { Field } from "@/modules/form/lib/field";
import { Model } from "@/modules/form/lib/model";
import { RequiredRule } from "@/modules/form/rules/required";
import { StringRule } from "@/modules/form/rules/string";
import { ref } from "vue";
import { FieldType } from "@/modules/crud/lib/crud";
import { EmailRule } from "@/modules/form/rules/email";
import { reactive } from 'vue';
import { api } from "@/lib/api";


type Item = {
  id?: number;
  attrs: {
    fname?: string;
    email?: string;
    phone?: number;
    jobname?: string;
    letter?: string;
    cv: {
      url?: string;
    };
  };
  read_status?: number;
  content_id?: number;
};

const clickedLinkIds = ref(new Set<number>());

const state = reactive({
  clickedLinks: {},
});


const fields = createFields(
  {
    type: FieldType.Number,
    name: "id",
    label: "ID",
    fitable: true,
    sortable: true,
    searchable: true,
  },
  {
    type: FieldType.String,
    name: "name",
    label: "Full Name",
    fitable: true,
    sortable: true,
    searchable: true,

  },
  {
    type: FieldType.Number,
    name: "mobile",
    label: "Mobile Number",
    fitable: true,
    sortable: true,
    searchable: true,
  },
  {
    type: FieldType.String,
    name: "email",
    label: "Email",
    fitable: true,
    sortable: true,
    searchable: true,
  },
  {
    type: FieldType.String,
    name: "jobname",
    label: "Job Applied",
    fitable: true,
    sortable: true,
    searchable: true,
  },
  {
    type: FieldType.String,
    name: "letter",
    label: "Letter",
    fitable: true,
    sortable: true,
    searchable: true,
  },
  {
    type: FieldType.String,
    name: "url",
    label: "CV",
    fitable: true,
    sortable: false,
    searchable: false,
  }
);

class data extends Model {
  get id(): Field {
    return this.field("id", translate("ID"), this.initData?.id ?? "");
  }

  get fname(): Field {
    return this.field("fname", translate("Name"), this.initData?.fname ?? "");
  }

  get phone(): Field {
    return this.field("phone", translate("Mobile"), this.initData?.phone ?? "");
  }
  get email(): Field {
    return this.field("email", translate("Email"), this.initData?.email ?? "");
  }
  get letter(): Field {
    return this.field("letter", translate("Letter"), this.initData?.letter ?? "");
  }
  get cv(): Field {
    return this.field("cv", translate("CV"), this.initData?.cv ?? "");
  }
  get jobname(): Field {
    return this.field("jobname", translate("Jobname"), this.initData?.jobname ?? "");
  }

  get rules(): any[] {
    return [
      [[this.fname], StringRule],
      [[this.fname], RequiredRule],
      [[this.phone], RequiredRule],
      [[this.email], EmailRule],
      [[this.email], RequiredRule],
      [[this.jobname], StringRule],
    ];
  }

}

const crud = ref<any>(null);
const modal = ref<any>(null);

async function handleLinkClick(itemId: number) {
  try {
    const updatedItem = { ...state.clickedLinks[itemId], read: 1 };
    state.clickedLinks = { ...state.clickedLinks, [itemId]: updatedItem };
  } catch (error) {
    console.error('Error updating read status:', error);
  }
}

</script>
<template>
  <Crud ref="crud" :fields="fields" :fetch="fetch<Item>('/form-data', '')">
    <template #nameValue="{ item }">
      {{ item?.attrs.fname ?? "--" }}
    </template>
    <template #mobileValue="{ item }">
      {{ item?.attrs.phone ?? "--" }}
    </template>
    <template #emailValue="{ item }">
      {{ item?.attrs.email ?? "--" }}
    </template>
    <template #jobnameValue="{ item }">
      {{ item?.attrs.jobname ?? "--" }}
    </template>
    <template #letterValue="{ item }">
      {{ item?.attrs.letter ?? "--" }}
    </template>
    <template #urlValue="{ item }">
      <span v-if="item?.attrs.cv.url">
        <a :href="item?.attrs.cv.url" target="_blank" rel="noopener noreferrer"
          :class="{ 'link-clicked': item.read_status === 1 }" class="cv-link-admin">
          View
        </a>
      </span>
      <span v-else>NO CV</span>
    </template>
  </Crud>
</template>
<style>
.link-clicked {
  color: rgb(143, 64, 143);
}

.cv-link-admin {
  text-decoration: none;
}
</style>
