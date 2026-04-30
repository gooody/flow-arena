<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed } from 'vue'
import EasyFormWrapper from "@/packages/EasyFormWrapper/index.vue";
import { USER_INFORMATION_FORM_FIELDS } from '../../forms/user';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'Information'
})

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  user: Object
  userErrors: Object
}

const props = withDefaults(defineProps<Props>(), {
  user: () => ({
    name:'',
    lastName:'',
    email:'',
    active:true,    
  }),
  userErrors: () => ({}),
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
    values:props.user,
    fields:USER_INFORMATION_FORM_FIELDS,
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
        :errors="userErrors?.errors"
        :errorMessage="userErrors?.message"
        @update:field="changeValue"
    />         
</template>
<style lang="scss">


</style>
