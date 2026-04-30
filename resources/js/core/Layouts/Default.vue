<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, watch, onMounted } from 'vue';
import ConfirmDialog from '@/shared/composables/confirm-dialog/ConfirmDialog.vue'

</script>
<template>
    <router-view></router-view>
    <ConfirmDialog/>
</template>
<style lang="scss">

</style>
