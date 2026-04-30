<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, onMounted } from 'vue';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import PageCard from '@/packages/PageCard/index.vue';
import ListTable from './List/Table.vue';
import ListCards from './List/Cards.vue';
import {useUserSettings} from '@/packages/UserSettings/use/useUserSettings';
import { AddOnsUseCase } from '../use-case/add-ons.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AddOnsListView'
});


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const {setBreadcrumbs} = useBreadcrumb();
const userSettings = useUserSettings('addOnsViewType');
let { list } = AddOnsUseCase()


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const items = ref([]);
const typeOfListOptions = ref([
  {text: { title:'Table', icon:'table-cells'  }, value: 'table'},
  {text: { title:'Cards', icon:'window-restore'  }, value: 'cards'},
]);


/**
 * ----------------------------------------------------------
 * Computed
 * ----------------------------------------------------------
 */
const typeOfListSelected = computed(() => userSettings.getValue('table'));


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const updateTypeOfList = (value) => {
     userSettings.setValue(value);
}

const loadAddOn = async () => {
    items.value = await list();
}

const onVueMounted = async () => {
    setBreadcrumbs('Add-ons');
    await loadAddOn();
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>
<template>
    <PageCard title="Add-ons">
        <template #CardHeaderButtons>
            <BFormRadioGroup
                :model-value="typeOfListSelected"
                :options="typeOfListOptions"
                @update:model-value="updateTypeOfList"
                name="radios-btn-default"
                button-variant="outline-primary"
                buttons
                class="pe-4"
            >
                <template #option="data">
                    <fa :icon="data.text.icon" /> 
                </template>        
            </BFormRadioGroup>
        </template>
         <template #card-body> 
            <Loader :actions="['AddOn.list']">
                <b-row>
                    <b-col v-if="'table' === typeOfListSelected">
                        <ListTable :items="items" />
                    </b-col>
                    <b-col v-else>
                        <ListCards :items="items" />
                    </b-col>
                </b-row>
            </Loader>
        </template>
    </PageCard>
</template>
<style lang="scss">

</style>
