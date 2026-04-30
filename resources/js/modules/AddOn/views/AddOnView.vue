<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, onMounted } from 'vue';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import Image from './Item/Image.vue';
import Info from './Item/Info.vue';
import Specification from './Item/Specification.vue';
import { DataPropInterface } from './Item/Interfaces'
import { AddOnUseCase } from '../use-case/add-on.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AddOnView'
});


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const {setBreadcrumbs} = useBreadcrumb();
let { load, chengeStatus } = AddOnUseCase()

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const appData = ref(<DataPropInterface>{});

    
/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const loadAddon = async ()  => {
    appData.value = await load();
}

const chengeAddonStatus = async (status:string)  => {
    await chengeStatus(status);
    await loadAddon();
}

const onVueMounted = async () => {
    setBreadcrumbs('Add-on');
    await loadAddon();
}


/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>
<template>
    <Loader :actions="['AddOn.load', 'AddOn.changeStatus']" >
        <b-container class="py-4">
            <div v-if="appData?.id">
                <b-row class="g-4">
                    <!-- APP IMAGE -->
                    <b-col md="4">
                        <Image :data="appData" @chengeStatus="chengeAddonStatus" />
                    </b-col>

                    <!-- APP INFO -->
                    <b-col md="8">
                        <Info :data="appData" />
                    </b-col>
                </b-row>
                
                <!-- DATA TYPES -->
                 <!--
                <b-row class="g-4 mt-1">
                    <b-col v-for="specification in appData.specifications" md="6">
                        <Specification :specification="specification" :data="appData" />
                    </b-col>
                </b-row>
                 -->
            </div>
        </b-container>
    </Loader>
</template>
<style lang="scss">

</style>
