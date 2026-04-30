<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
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
    title: string
    status:number
    image:string
};

interface Props {
    items: Item[]
};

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
        key: 'status',
        label: 'Status',
        thClass:"text-center cln-status",
    },
    {
        key: 'image',
        label: '',
        thClass:"text-center cln-image",
    },
    {
        key: 'title',
        label: 'Title 111',
        thClass:"text-center cln-title",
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
    return addOn.getAddOnCollage( item.addOnAlias ) 
}



</script>
<template>
   <b-table
      hover
      :items="items"
      :fields="fields"
      class="automation-table"
    >
        <template #cell(status)="data">
            <BBadge v-if="0 == data.value" variant="warning">
                Disabled
            </BBadge>
            <BBadge v-if="1 == data.value" variant="info">
                Dev Mode
            </BBadge>
            <BBadge v-if="2 == data.value" variant="success">
                Enabled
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
            <b-button :to="{ name:'Automation', params: { id: data.item.id }, }" variant="primary" title="Edit Automation" size="sm">
                <fa icon="pencil-square" /> 
                More... >>
            </b-button>
        </template>
    </b-table>
</template>
<style lang="scss">
.automation-table {
    vertical-align: middle;
    .cln-status {width: 70px}
    .cln-image {width: 92px}
    .cln-edit { width: 140px; }
}
</style>
