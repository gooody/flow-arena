<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted, computed } from 'vue';
import { AutomationAddOnOptionsModalUseCase } from '../../use-case/automation-add-on-options-modal.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AddOnOptionsModal'
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const {
    isAddOnDeletable,
    isModalOpened,
    addOnOptionsFormComponent,
    addOnUses,
    init,
    deInit,
    deleteAddOn,
} = AutomationAddOnOptionsModalUseCase()

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const open = (_workflowEvent, automation) => {
    init(_workflowEvent, automation);
}
const close = () => {
    deInit();
}

defineExpose({
  open,
  close,
})

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
// onMounted(onVueMounted)


</script>


<template>
    <div>
        <BModal
            v-model="isModalOpened"
            @hide="close"
            id="addon-options-modal"
            title="Options"
            size="xl"
            scrollable
            no-close-on-esc
            no-close-on-backdrop
        >
            <b-row v-if="addOnOptionsFormComponent" class="modal-body">
                <component 
                    :is="addOnOptionsFormComponent" 
                    :add-on-uses="addOnUses"
                />
            </b-row>
            <template #footer>
                <div class="w-100">
                    <BButton 
                        @click="deleteAddOn" 
                        :disabled="!isAddOnDeletable"
                        variant="outline-danger" 
                        class="float-start"
                    >
                        Delete Add-on
                    </BButton>
                    <BButton
                        variant="primary"
                        size="sm"
                        class="float-end"
                        @click="close"
                    >
                        Close
                    </BButton>
                </div>
            </template>
        </BModal>
	</div>
</template>
<style lang="scss">
.modal-body {
    min-height: 60vh;
}

</style>
