<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import { UserAccessGroupsUseCase } from '../../use-case/user-access-groups.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AccessGroups'
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const { loadAccessGroups } = UserAccessGroupsUseCase();

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  accessGroups:string[];
}

const props = withDefaults(defineProps<Props>(), {
  accessGroups: () => []
})

const emit = defineEmits<{
  (e: 'change', value:string[]): void
}>()

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const options = ref([])

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */

const change = async (val:string[]) => {
    emit('change', val);
}

const onVueMounted = async () => {
    let servers = await loadAccessGroups();
    options.value = servers.map(item => ({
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
        :model-value="accessGroups"
        :options="options"
        @update:model-value="change"
        switch
        stacked
    />
</template>
<style lang="scss">


</style>
