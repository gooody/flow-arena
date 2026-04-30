<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, watch, onMounted } from 'vue';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import PageCard from '@/packages/PageCard/index.vue';
import NewAutomationModal from './Item/NewAutomationModal.vue';
import SettingsModal from './Item/SettingsModal.vue';
import AddOnOptionsModal from './Item/AddOnOptionsModal.vue';
import NewAddOnModal from './Item/NewAddOnModal.vue';
import { AutomationUseCase } from '../use-case/automation.use-case';


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AutomationView'
});


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const WorkflowContainerRef = ref<HTMLInputElement | null>(null);
const AddNewAddOnModalRef = ref<HTMLInputElement | null>(null);
const AddOnOptionsModalRef = ref<HTMLInputElement | null>(null);
const SettingsModalRef = ref<InstanceType<typeof SettingsModal> | null>(null);

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const {setBreadcrumbs} = useBreadcrumb();
const { 
    automationData, 
    saveAutomationSettings,
    load, 
    isNew, 
    initWorkflow, 
    addNewAddon,
    registerModal,
    constants: {  
        AddOnOptionsModalConst,
        AddNewAddOnModalConst,
    },

} = AutomationUseCase();

/**
 * ----------------------------------------------------------
 * Computed
 * ----------------------------------------------------------
 */
const isAutomationNew = computed(() => isNew() );

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const onVueMounted = async () => {
    if (isAutomationNew.value) {
        setBreadcrumbs('Automation', 'New');
    }
    else {
        await load();
        await initWorkflow(WorkflowContainerRef.value)
        updateBreadcrumbs();

        registerModal(AddNewAddOnModalConst, AddNewAddOnModalRef.value);
        registerModal(AddOnOptionsModalConst, AddOnOptionsModalRef.value);
    }
}

const updateBreadcrumbs = () => {
    setBreadcrumbs('Automation', automationData.value.title );
}

const openSettingsModal = () => {
    SettingsModalRef.value.open();
}

const saveAutomationData = async (newData) => {
    await saveAutomationSettings(newData);
    updateBreadcrumbs();
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)


</script>
<template>
    <Loader :actions="['Automation.load', 'Automation.create']" >
        <NewAutomationModal v-if="isAutomationNew" />

        <div v-if="!isAutomationNew && automationData">
            <NewAddOnModal 
                ref="AddNewAddOnModalRef"
                @add-addon="addNewAddon" 
            />
            <AddOnOptionsModal ref="AddOnOptionsModalRef" />

            <SettingsModal 
                ref="SettingsModalRef" 
                :automationData="automationData" 
                @save="saveAutomationData"
            />

            <PageCard v-if="automationData" :title="isAutomationNew?'Add new automation':'Edit automation'">
                <template #CardHeaderButtons>
                    <b-button @click="openSettingsModal()" variant="outline-primary" title="Settings">
                        <fa icon="gear" /> 
                    </b-button> 
                </template>
                <template #card-body>
                    <div ref="WorkflowContainerRef" style="width: 100%; height:80vh"></div>
                </template>
                <template #footer>
                    <div v-if="!isAutomationNew" class="text-end"> 
                        Created At: 
                        <Moment :date-u="automationData.createdAt" format="DD.MM.YYYY" />  
                    </div>
                </template>
            </PageCard>

        </div>
    </Loader>
</template>
<style lang="scss">

</style>
