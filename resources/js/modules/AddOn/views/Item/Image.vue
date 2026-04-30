<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, } from 'vue';
import PageCard from '@/packages/PageCard/index.vue';
import {DataPropInterface} from './Interfaces';
import { useAddOn } from '@/shared/composables/add-on/useAddOn';


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AddOnImage',
})

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */

interface Props {
  data: DataPropInterface,
}
const props = defineProps<Props>();

const emit = defineEmits<{
  (e: 'chengeStatus', value: string): void
}>();


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */

const addOn = useAddOn()


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const addOnCollage = ref( addOn.getAddOnCollage( props.data.alias ) );
    

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const chenge = (status) => {
    emit('chengeStatus', status);
}


</script>
<template>
    <PageCard
        :img-src="addOnCollage"
        :img-alt="props.data.title"
        :style="'min-height: 360px;'"
    >
         <template #card-body>
            <BFormCheckbox
                    v-if="'removed' !== data.status"
                    v-model="data.status"
                    @update:model-value="chenge"
                    value="enabled"
                    unchecked-value="disabled"
                    switch
                    size="lg"
                >
                App {{data.status}}
            </BFormCheckbox>
            <BBadge v-else variant="danger">
                App {{data.status}}
            </BBadge>
        </template>
    </PageCard>
</template>
<style lang="scss">

</style>
