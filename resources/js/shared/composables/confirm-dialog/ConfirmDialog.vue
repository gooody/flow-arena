<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { useWarningModal } from './useConfirmDialog';



/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const { isOpen, message, confirm, cancel } = useWarningModal()


</script>

<template>
    <BModal 
        id="modal-center"
        centered
        title="Confirm?"
        v-model="isOpen"
        @ok="confirm"
        @cancel="cancel"
        header-bg-variant="secondary"
        header-text-variant="dark"
        body-bg-variant="light"
        body-text-variant="dark"
        footer-bg-variant="light"
        footer-text-variant="dark"

    >
        <p class="my-4">
            {{ message }}
        </p>
        <template #footer="{ ok, cancel, hide }">
            <BButton size="lg" variant="outline-warning" class="btn-cancel" @click="cancel()"> 
                Cancel 
            </BButton>
            <BButton size="lg" variant="success" class="btn-ok" @click="ok()"> 
                OK 
            </BButton>
        </template>
    </BModal>

</template>
<style lang="scss">
#modal-center {
    .modal-footer {
        justify-content: center;
        
        .btn {
            min-width: 160px;
        }
        .btn-cancel {

            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        .btn-ok {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
    }
}

</style>