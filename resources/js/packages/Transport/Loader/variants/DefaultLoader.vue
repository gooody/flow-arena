
<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onBeforeUnmount } from 'vue';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'DefaultLoader'
});

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const active = ref(false)

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const created = () => {
    setTimeout(()=>{
        active.value = true;
    });
};


/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */

onBeforeUnmount( () => {
    active.value = false;
} );

created();

</script>
<template>
    <div class="loader-wrapper">
        <div class="loader loader-1">
            <BSpinner
                variant="success"
                label="Spinning"
                class="mx-1"
            />
        </div>
    </div>
</template>
<style scoped lang="scss">
</style>
