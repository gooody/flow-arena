<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
//import { ref, computed, watch, onMounted } from 'vue'
import Profile from "./Toolbar/Profile.vue";
import Breadcrumb from "./Toolbar/Breadcrumb.vue";

</script>
<template>
    <!-- TOOLBAR -->
    <header class="ide-toolbar d-flex justify-content-between">
          <Breadcrumb />
          <Profile />
    </header>
</template>
<style lang="scss">

</style>
