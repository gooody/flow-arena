<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import { UserGroupPermissionsUseCase } from '../../use-case/user-groups-permissions.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AdminPanelPermissions'
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const { loadAdminPanelPermissionsList } = UserGroupPermissionsUseCase();

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  permissions:string[];
}

const props = withDefaults(defineProps<Props>(), {
  permissions: () => []
})

const emit = defineEmits<{
  (e: 'change', value:string[]): void
}>();

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const options = ref([ ]);

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */

const change = async (val:string[]) => {
    emit('change', val);
}

const onVueMounted = async () => {
    let permissions = await loadAdminPanelPermissionsList();
    options.value = permissions.map(item => ({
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
        :model-value="permissions"
        :options="options"
        @update:model-value="change"
        switch
        stacked
    />
</template>
<style lang="scss">


</style>
