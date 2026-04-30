<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import UserGroupHttp from '../../http/user-group.http';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AllowedServers'
});

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  servers:string[];
}

const props = withDefaults(defineProps<Props>(), {
  servers: () => []
});

const emit = defineEmits<{
  (e: 'change', value:string[]): void
}>();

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
    let servers = (await new UserGroupHttp().availableServers()).servers;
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
onMounted(onVueMounted);

</script>
<template>
    <BFormCheckboxGroup
        :model-value="servers"
        :options="options"
        @update:model-value="change"
        switch
        stacked
    />
</template>
<style lang="scss">


</style>
