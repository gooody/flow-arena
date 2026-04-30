<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import PageCard from '@/packages/PageCard/index.vue';
import { SpecificationInterface, DataPropInterface } from './Interfaces'


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AddOnSpecification'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  data: DataPropInterface,
  specification: SpecificationInterface,
}
const props = defineProps<Props>();

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const fields = ref([
    {
        key: 'name',
        label: 'Name',
        class: 'cln-name'
    },
    {
        key: 'type',
        label: 'Type',
        class: 'cln-type'
    },
    {
        key: 'description',
        label: '',
        class: 'cln-description'
    },
]);


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const getBadgeVariant = (type) => {
    const badgeVariants = {
        string: 'info',
        number: 'success',
        boolean: 'light',
    }
    return badgeVariants[type] || 'warning';
}

</script>
<template>
    <PageCard :title="specification.title">
        <template #CardHeaderButtons>
            <!-- TODO: add Filers -->
        </template>
         <template #card-body>
            <b-table
              :items="specification.variables"
              :fields="fields"
              class="specification-table"
            >
                <template #cell(description)="data">
                    <BPopover>
                        <template #target> 
                            <BButton variant="outline-success">
                                <fa icon="circle-info" />
                            </BButton>
                        </template>
                        <template #title>
                            {{ data.item.name  }}
                        </template>
                        {{ data.item.description  }}
                    </BPopover>                    
                </template>
                <template #cell(type)="data">
                    <BBadge :variant="getBadgeVariant(data.item.type)">
                        {{ data.item.type }}
                    </BBadge>                  
                </template>
            </b-table>
        </template>
    </PageCard>
</template>
<style lang="scss">
.specification-table {
    vertical-align: middle;
    .cln-name { }
    .cln-description {
        width: 65px;
        .popover-header {
            background-color: var(--ide-sidebar-hover-bg);
        }
    }
    .cln-type {
        width: 100px;
    }
}
</style>
