<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, onMounted } from 'vue';
import { useStore, } from 'vuex'
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import PageCard from '@/packages/PageCard/index.vue';
import {useUserSettings} from '@/packages/UserSettings/use/useUserSettings';
import { AutomationConstants } from '../constants/automation';
import ListTable from './List/Table.vue';
import ListCards from './List/Cards.vue';
import { AutomationsUseCase } from '../use-case/automations.use-case'

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AutomationsListView'
});


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const store = useStore();
const {setBreadcrumbs} = useBreadcrumb();
const userSettings = useUserSettings('automationsViewType');
const { list } = AutomationsUseCase();

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const newItemParam = ref(AutomationConstants.newUrlKey);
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
const typeOfListSelected = computed(() => userSettings.getValue('cards') );


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const loadAutomations = async () => {
    items.value = await list();
}

const updateTypeOfList = (value) => {
     userSettings.setValue(value);
}

const onVueMounted = async () => {
    setBreadcrumbs('Automations'); 
    await loadAutomations();
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>
<template>
    <PageCard title="Automations">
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
            <b-button :to="{ name:'Automation', params: { id: newItemParam }, }" variant="outline-primary" title="Add Automation">
                <fa icon="plus" /> 
                Add Automation
            </b-button>
        </template>
         <template #card-body> 
            <Loader :actions="['Automation.list']" >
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
