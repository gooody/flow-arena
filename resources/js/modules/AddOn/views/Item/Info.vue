<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import PageCard from '@/packages/PageCard/index.vue';
import {DataPropInterface} from './Interfaces'

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AddOnInfo'
});

/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  data: DataPropInterface,
}
const props = defineProps<Props>();


</script>
<template>
    <PageCard :title="props.data.title" :style="'min-height: 360px;'">
        <template #CardHeaderButtons>
            <!-- TODO: add Filers -->
        </template>
         <template #card-body>
            <!-- LANGUAGE -->
            <b-row class="mb-4">
                <b-col mb="4">
                    <BBadge variant="info" class="me-2">
                        {{ props.data.language }}
                    </BBadge>
                </b-col>
                <b-col mb="4">
                    <strong>Version:</strong>
                    <br />
                    {{ props.data.version }}
                </b-col>
                <b-col mb="4">
                    <strong>Created date:</strong>
                    <br />
                    {{ props.data.createdDate }}
                </b-col>
                
                <b-col mb="4">
                    <strong>Last update:</strong> <br />
                    {{ props.data.lastUpdate }}
                </b-col>
            </b-row>
            <hr/>
            
            <!-- DESCRIPTION -->
            <p class="text-muted mb-4">
                {{ props.data.description }}
            </p>
        </template>
    </PageCard>
</template>
<style lang="scss">

</style>
