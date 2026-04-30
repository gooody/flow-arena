<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed } from 'vue'
import { useRoute } from 'vue-router'
// import UserCard from '@/components/UserCard.vue'

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'Automations'
})

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */

type Automation = {
    id:number,
    title:string,
};

interface Props {
   automations: Automation[],
};

const props = withDefaults(defineProps<Props>(), {
  automations: (): Automation[] => [],
})

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const fields = ref([
    {
        key: 'edit',
        label: ' ',
        class: 'cln-edit'
    },
    {
        key: 'title',
        label: 'Title',
    },
]);

</script>


<template>    
    <b-table
        hover
        :items="automations"
        :fields="fields"
        class="automation-table"
    >
        <template #cell(edit)="data">
            <b-button :to="{ name:'Automation', params: { id: data.item.id }, }" variant="primary" title="Edit Automation" size="sm">
                <fa icon="pencil-square" /> 
            </b-button>
        </template>
    </b-table>
</template>
<style lang="scss">
.automation-table {
    .cln-edit{
        width: 60px;
    }
}

</style>
