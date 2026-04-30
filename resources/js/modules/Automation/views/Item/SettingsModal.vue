<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'SettingsModal'
});

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */

interface Props {
  automationData: object
}

const props = defineProps<Props>()


const emit = defineEmits<{
  (e: 'save', val:object): void
}>()


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const isModalOpen = ref(false);
const statusOptions = ref([
    {value: 0, text: 'Disabled'},
    {value: 1, text: 'Dev Mode'},
    {value: null, text: '- - - - - - - - - - - - ', disabled: true},
    {value: 2, text: 'Enabled'},
])

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
let workflowId, workflowNode;

const open = () => {
    isModalOpen.value = true;
};

const save = () => {
    emit('save', props.automationData)
    isModalOpen.value = false;
};

defineExpose({
  open
});

</script>
<template>
    <div>
        <BModal
            v-model="isModalOpen"
            id="add-addon-modal"
            title="Settings"
            size="xl"
            scrollable
            no-close-on-backdrop
            @ok="save"
        >
            <b-row>
                <b-col md="12">
                    <BFormGroup
                        label="Title:"
                        label-class="mb-1"
                    >
                        <BFormInput
                            v-model="automationData.title"
                            trim
                        />
                    </BFormGroup>
                </b-col>
                <b-col md="12" class="mt-3">
                    <BFormGroup
                        label="Status:"
                        label-class="mb-1"
                    >
                        <BFormSelect
                            v-model="automationData.status"
                            :options="statusOptions"
                        />
                    </BFormGroup>

                </b-col>
            </b-row>
        </BModal>
    </div>
</template>
<style lang="scss">

.item-card:hover {
    background-color: #FFFFFF10;
}

</style>
