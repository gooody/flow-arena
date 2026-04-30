<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import PageCard from '@/packages/PageCard/index.vue';
import { UserGroupConstants } from '../constants/user-group';
import { UserGroupsUseCase } from '../use-case/user-groups.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'GroupsListView'
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const { setBreadcrumbs } = useBreadcrumb();
const { loadList } = UserGroupsUseCase();

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const fields = ref([
    {
        key: 'title',
        label: 'Title',
    },
    {
        key: 'edit',
        label: ' ',
        class: 'cln-edit'
    },
]);

const items = ref([]);
const newItemParam = ref(UserGroupConstants.newUrlKey);

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const loadUserGroups = async () => {
    items.value = await loadList();
}

const onVueMounted = async () => {
    setBreadcrumbs('Groups');
    await loadUserGroups();
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>
<template>
    <PageCard title="Groups">
        <template #CardHeaderButtons>
          <b-button :to="{ name:'UserGroup', params: { id: newItemParam }, }" variant="outline-primary" title="Add Group">
            <fa icon="plus" /> 
            Add Group
          </b-button>
        </template>

         <template #card-body> 
            <Loader :actions="['UserGroup.list']" >
                <b-row>
                    <b-col>
                        <b-table
                            hover
                            :items="items"
                            :fields="fields"
                            class="user-group-table"
                        >
                            <template #cell(edit)="data">
                                <b-button :to="{ name:'UserGroup', params: { id: data.item.id }, }" variant="primary" title="Edit Group" size="sm">
                                <fa icon="pencil-square" /> 
                                Edit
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
.user-group-table {
    .cln-edit { width: 140px; }
}
</style>
