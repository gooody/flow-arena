

<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, watch, onMounted } from 'vue';
import { useStore } from 'vuex';
//import { UI_GETTER_BREADCRUMBS } from '../../../store/Constants';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'Breadcrumb'
})


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const store = useStore();
const { getBreadcrumbs } = useBreadcrumb()

/**
 * ----------------------------------------------------------
 * Computed
 * ----------------------------------------------------------
 */
const breadcrumbs = computed(() => getBreadcrumbs() )

</script>
<template>
    <div class="d-flex align-items-center gap-2">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li v-for="(breadcrumb, i) in breadcrumbs" :class="{ active: i === breadcrumbs.length-1 }" class="breadcrumb-item">
                {{breadcrumb}}
            </li>
        </ol>
      </nav>
    </div>
</template>
<style lang="scss">

</style>
