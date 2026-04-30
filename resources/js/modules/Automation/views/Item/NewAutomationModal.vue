<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import AddOnModalList from './AddOnModalList.vue';
import { useRouter, } from 'vue-router';
import { AutomationCreateModalUseCase } from '../../use-case/automation.create-modal.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'NewAutomationModal'
});


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const isModalOpen = ref(true);
const title = ref('');
const addon = ref(null);
let router = useRouter();

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const { create } = AutomationCreateModalUseCase();

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const selectedAddon = (_addon) => {
    addon.value = _addon
}

const createAutomation = async () => {
    const automation = await create(title.value, addon.value.id, );
    router.push({name:'Automation', params:{ id:automation.id } });
}


</script>
<template>
    <div>
        <BModal
            v-model="isModalOpen"
            title="New Automation"
            size="xl"
            scrollable
            no-header-close
            no-close-on-esc
            no-close-on-backdrop
            ok-only
            :ok-disabled="!(''!=title && addon)"
            @ok="createAutomation"
        >
            <b-row>
                <b-col md="12" class="mb-1">
                    <BFormGroup
                        label="Title:"
                        label-class="mb-1"
                    >
                        <BFormInput
                            v-model="title"
                            trim
                        />
                    </BFormGroup>
                    <hr />
                </b-col>
                <AddOnModalList 
                    @selected="selectedAddon" 
                    btnTitle="Use" 
                    icon="plus" 
                    :use-block-types="['terminal','trigger']" 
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
