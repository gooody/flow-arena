<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';

//import { BaseButtonVariant } from 'bootstrap-vue-next';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'Submit'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */

type BaseButtonVariantType = 'primary'|'secondary'|'success'|'danger'|'warning'
                            |'info'|'light'|'dark'|'outline-primary'|'outline-secondary'
                            |'outline-success'|'outline-danger'|'outline-warning'
                            |'outline-info'|'outline-light'|'outline-dark';

interface Props {
  variant?: BaseButtonVariant
  attr?: object
  field?: object
}
 
const props = withDefaults(defineProps<Props>(), {
    variant: 'primary'
})

</script>
<template>
    <BButton 
        type="submit" 
        :variant="variant" 
        v-bind="attr"
    >
      {{ field.label }}
    </BButton>
</template>
<style lang="scss">
</style>
