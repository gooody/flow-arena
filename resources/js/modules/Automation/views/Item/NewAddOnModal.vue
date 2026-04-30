<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import AddOnModalList from './AddOnModalList.vue';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'NewAddOnModal'
});

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
const emit = defineEmits<{
  (e: 'add-addon', id:number, workflowEvent:any): void
}>()

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const isModalOpen = ref(false);
let workflowEvent = null;

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */

const open = (_workflowEvent) => {
    isModalOpen.value = true;
    workflowEvent = _workflowEvent;
}
const close = () => {
    isModalOpen.value = false;
    workflowEvent = null;
}

const selectedAddon = (addon) => {
    emit('add-addon', addon.id, workflowEvent);
};

defineExpose({
  open,
  close,
});

</script>


<template>
    <div>
        <BModal
            v-model="isModalOpen"
            @hide="close"
            id="add-addon-modal"
            title="Select Add-On"
            size="xl"
            scrollable
            no-footer
            no-header
        >
            <b-row>
                <AddOnModalList 
                    @selected="selectedAddon" 
                    btnTitle="Add" 
                    icon="plus" 
                    :except-block-types="['terminal','trigger']" 
                />
            </b-row>
        </BModal>
    </div>
</template>
<style lang="scss">

.item-card:hover {
    background-color: #FFFFFF10;
}

</style>
