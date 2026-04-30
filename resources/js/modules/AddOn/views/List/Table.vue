<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, } from 'vue';
import { useAddOn } from '@/shared/composables/add-on/useAddOn';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'ListTable'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
type Item = {
    id:number,
    alias: string
    title: string
    description:string
    status:string
};

interface Props {
  items: Item[]
}

const props = withDefaults(defineProps<Props>(), {
  items: () => []
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */

const addOn = useAddOn()


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const fields = ref([
    {
        key: 'enabled',
        label: 'Status',
        thClass:"text-center cln-enabled",
    },
    {
        key: 'image',
        label: '',
        thClass:"text-center cln-image",
    },
    {
        key: 'title',
        label: 'Title',
        thClass:"text-center cln-title",
    },
    {
        key: 'description',
        label: 'Title 111',
        thClass:"text-center cln-description",
    },
    {
        key: 'edit',
        label: ' ',
        thClass:"text-center cln-edit",
    },
]);

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const getImage = (item:Item) => {
    return addOn.getAddOnCollage( item.alias ) 
}




</script>
<template>
   <b-table
      hover
      :items="items"
      :fields="fields"
      class="add-on-table"
    >
        <template #cell(enabled)="data">
            <BBadge :variant="'enabled' == data.item.status?'success':('disabled' == data.item.status?'warning':'danger')">
                {{data.item.status}} 
            </BBadge>
        </template>
        <template #cell(image)="data">
            <BImg
                thumbnail
                fluid
                width="75"
                height="75"
                :src="getImage(data.item)"
                :alt="data.item.title"
            />
        </template>
        <template #cell(edit)="data">
            <b-button :to="{ name:'AddOn', params: { id: data.item.id }, }" variant="primary" title="Edit Add-on" size="sm">
            <fa icon="pencil-square" /> 
                More... >>
            </b-button>
        </template>
    </b-table>
</template>
<style lang="scss">
.add-on-table {
    vertical-align: middle;
    .cln-enabled {width: 70px}
    .cln-image {width: 92px}
    .cln-title {width: 330px}
    //.cln-description {}
    .cln-edit { width: 140px; }
}
</style>
