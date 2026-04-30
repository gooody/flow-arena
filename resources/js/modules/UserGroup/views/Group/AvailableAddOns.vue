<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import { UserGroupAvailableAddOnsUseCase } from '../../use-case/user-groups-available-add-ons.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AvailableAddOns'
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const { loadAvailableAddOnsList } = UserGroupAvailableAddOnsUseCase();


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  addOns:string[];
}

const props = withDefaults(defineProps<Props>(), {
  addOns: () => []
})

const emit = defineEmits<{
  (e: 'change', value:string[]): void
}>()

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const options = ref([]);

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */

const change = async (val:string[]) => {
    emit('change', val);
}

const onVueMounted = async () => {
    let addOns = await loadAvailableAddOnsList();
    options.value = addOns.map(item => ({
       value: item.id, 
       text: item.title
    }));
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>
<template>
    <BFormCheckboxGroup
        :model-value="addOns"
        :options="options"
        @update:model-value="change"
        switch
        stacked
    />
</template>
<style lang="scss">


</style>
