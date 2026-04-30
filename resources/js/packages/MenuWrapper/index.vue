<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref } from 'vue'
import MenuWrapper from './MenuWrapper';
import MenuWrapperComponent from './MenuWrapperComponent.vue';
import { MenuDataType } from './types';


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'MenuItems'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  items: MenuDataType[],
  ulClass:string,
  liClass:string,
  titleWrapperClass:string,
}

const props = withDefaults(defineProps<Props>(), {
  items: () => [],
  ulClass:'sidebar-menu',
  liClass:'sidebar-item',
  titleWrapperClass:'sidebar-item-title',
});

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const menuItems = ref( new MenuWrapper(props.items) );

</script>
<template>
    <MenuWrapperComponent 
        :items="menuItems"
        :ulClass="props.ulClass"
        :liClass="props.liClass"
        :titleWrapperClass="props.titleWrapperClass"
    /> 
</template>
<style lang="scss">
</style>

