<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed } from 'vue'
import EasyFormWrapper from "@/packages/EasyFormWrapper/index.vue";
import { GROUP_INFORMATION_FORM_FIELDS } from '../../forms/group';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'Information'
});

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  group: Object
  userGroupFormErrors: Object
}

const props = withDefaults(defineProps<Props>(), {
  group: () => ({
    title:'',
    active:true,    
  }),
  userGroupFormErrors:  () => ({ }),
})

const emit = defineEmits<{
  (e: 'change', fieldName:string, value:string): void
}>()


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const form = ref({
    values:props.group,
    fields:GROUP_INFORMATION_FORM_FIELDS,
    errors:{},        
});


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const changeValue = (fieldName:string, value) => {
   emit('change', fieldName, value);
}

</script>
<template>
    <EasyFormWrapper 
        v-model="form.values" 
        :fields="form.fields" 
        :errors="userGroupFormErrors?.errors"
        :errorMessage="userGroupFormErrors?.message"
        @update:field="changeValue"
    />   

</template>
<style lang="scss">


</style>
