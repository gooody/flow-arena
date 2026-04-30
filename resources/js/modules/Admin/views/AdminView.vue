<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, watch, onMounted, } from 'vue';
import Sidebar from './components/Sidebar.vue'
import Toolbar from './components/Toolbar.vue'
import Footer from './components/Footer.vue'
import {useUserSettings} from '@/packages/UserSettings/use/useUserSettings';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AdminView'
})

/**
 * ----------------------------------------------------------
 * Composables 
 * ----------------------------------------------------------
 */
const userSettings = useUserSettings();

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const onVueMounted = async () => {
    await userSettings.loadSettings();
    
    //const themeSettingName = 'theme';
    //const themeSelected = computed(() => store.getters[UI_GETTER_SETTINGS](themeSettingName));
    //document.body.setAttribute('data-bs-theme', themeSelected.value)
    //document.body.classList.add(themeSelected.value);
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)


</script>
<template>
    <div class="ide-dashboard">
        <Sidebar />
        <Toolbar />
        <!-- MAIN CONTENT -->
        <main class="ide-main p-4">
            <div>
            <router-view :key="$route.params?.id" />
            </div>
        </main>
        <Footer />
    </div>
    <div class="ide-footer text-center">
      © 2026 Flow Arena
    </div>
</template>
<style lang="scss">

</style>
