<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import MenuWrapper from '@/packages/MenuWrapper/index.vue';
import { MENU_ITEMS_LIST } from './MenuItemsList'
import { ref, } from 'vue'


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'Menu'
});


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const menuItems = ref( MENU_ITEMS_LIST );

</script>
<template>
    <div class="sidebar">
        <MenuWrapper 
            :items="menuItems" 
            ul-class="sidebar-menu"
            li-class="sidebar-item"
            title-wrapper-class="sidebar-item-title"
        />
    </div>
</template>
<style lang="scss">
</style>
