<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import PageCard from '@/packages/PageCard/index.vue';
import { LogsListUseCase } from '../use-cases/logs-list.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'LogsListView'
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const {setBreadcrumbs} = useBreadcrumb();
const logsListUseCase = LogsListUseCase()

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const items = ref([]);
const fields = ref([
    {
        key: 'status',
        label: '',
        class: 'cln-status'
    },
    {
        key: 'date',
        label: 'Date',
        class: 'cln-date'
    },
    {
        key: 'automationTitle',
        label: 'Automation',
        class: 'cln-automation'
    },
    {
        key: 'message',
        label: 'Message',
    },
    {
        key: 'show',
        label: ' ',
        class: 'cln-show'
    },
]);


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const loadLogs = async () => {
    items.value = await logsListUseCase.loadList();
}

const onVueMounted = async () => {
    setBreadcrumbs('Logs'); 
    await loadLogs();
}


/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>
<template>
    <PageCard title="Logs">
        <template #CardHeaderButtons>
            <!-- TODO: add Filers -->
        </template>
         <template #card-body>
            <Loader :actions="['Log.list']" >
                <b-row>
                    <b-col>
                        
                        <b-table
                        hover
                        :items="items"
                        :fields="fields"
                        class="logs-table"
                        >
                            <template #cell(date)="data">
                                <Moment format="HH:mm DD/MM/YYYY " :data-u="data.item.date" />
                            </template>
                            <template #cell(status)="data">
                                <BBadge v-if="3== data.item.status" variant="danger" title="Error">
                                    <fa icon="bug" /> 
                                </BBadge>
                                <BBadge v-if="2 == data.item.status" variant="warning" title="Warning">
                                    <fa icon="circle-exclamation" />
                                </BBadge>                        
                                <BBadge v-if="1 == data.item.status" variant="success" title="Success">
                                    <fa icon="circle-check" />
                                </BBadge>
                            </template>
                            <template #cell(show)="data">
                                <!--b-button :to="{ name:'Log', params: { id: data.item.id }, }" variant="primary" title="Show Details" size="sm"></b-button -->
                                <b-button variant="primary" title="Show Details" size="sm">
                                <fa icon="circle-info" /> 
                                Details
                                </b-button>
                            </template>
                        </b-table>
                    </b-col>
                </b-row>
            </Loader>
        </template>
    </PageCard>
</template>
<style lang="scss">
.logs-table {
    .cln-status { width: 40px; }
    .cln-date { width: 150px; }
    .cln-automation { width: 300px; }
    .cln-show { width: 140px; }
}
</style>
