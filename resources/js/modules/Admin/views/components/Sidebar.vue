<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, watch, onMounted } from 'vue'
import logoImage from './assets/logo/logo.png'
import Menu from './Sidebar/Menu.vue'

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
    name: 'Sidebar'
});

</script>
<template>
  <!-- SIDEBAR -->
    <aside class="ide-sidebar">
        <router-link :to="{name:'Home'}">
            <div class="logo d-flex align-items-center m-3 mb-3">
                <BImg
                  :src="logoImage"
                  fluid
                  alt="Flow Arena"
                />        
            </div>
        </router-link>
        <Menu />
    </aside>
</template>
<style lang="scss">

</style>
