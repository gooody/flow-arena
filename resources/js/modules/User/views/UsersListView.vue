

<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import PageCard from '@/packages/PageCard/index.vue';
import { UserConstants } from '../constants/user-constants';
import { UsersUseCase } from '../use-case/users.use-case';


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'UsersListView'
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const {setBreadcrumbs} = useBreadcrumb();
const { loadList } = UsersUseCase();


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const fields = ref([
    {
        key: 'name',
        label: 'Name',
    },
    {
        key: 'lastName',
        label: 'Last Name',
    },
    {
        key: 'email',
        label: 'Email',
    },
    {
        key: 'edit',
        label: ' ',
        class: 'cln-edit'
    },
]);

const items = ref([]);
const newItemParam = ref(UserConstants.newUrlKey);

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const loadUsers = async () => {
  items.value = await loadList();
}

const onVueMounted = async () => {
    setBreadcrumbs('Users');
    await loadUsers();
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>
<template>
    <PageCard title="Users">
        <template #CardHeaderButtons>
          <b-button :to="{ name:'User', params: { id: newItemParam }, }" variant="outline-primary" title="Add User">
            <fa icon="plus" /> 
            Add User
          </b-button>
        </template>

         <template #card-body>
            <Loader :actions="['User.list']" >
                <b-row>
                    <b-col>
                        <b-table
                            hover
                            :items="items"
                            :fields="fields"
                            class="user-table"
                        >
                            <template #cell(edit)="data">
                                <b-button :to="{ name:'User', params: { id: data.item.id }, }" variant="primary" title="Edit User" size="sm">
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
.user-table {
    .cln-edit { width: 140px; }
}

</style>
