<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, onMounted } from 'vue';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import PageCard from '@/packages/PageCard/index.vue';
import Information from './Group/Information.vue';
import AdminPanelPermissions from './Group/AdminPanelPermissions.vue';
//import AllowedServers from './Group/AllowedServers.vue';
import AvailableAddOns from './Group/AvailableAddOns.vue';
import { UserGroupUseCase } from '../use-case/user-group.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'GroupView'
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const {setBreadcrumbs} = useBreadcrumb();
const { load, isGroupNew, save, userGroupFormErrors } = UserGroupUseCase();

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const group = ref(null);


/**
 * ----------------------------------------------------------
 * Computed
 * ----------------------------------------------------------
 */
//const id = computed(() => parseInt(`${route.params.id}`) );
const isNew = computed(() => isGroupNew );


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const saveGroup = async () => {
    await save(group.value)
}

const loadGroup = async () => {
    group.value = await load();
}

const onVueMounted = async () => {
    if (isNew.value) {
        setBreadcrumbs('Group', 'New');
        group.value = { 
            title:'',
            active:true,
            allowedServers:[],
            permissions:[],
            availableAddOns:[],
            createdAt:0,
        };
    }
    else {
        await loadGroup();
        setBreadcrumbs('User', group.value.title );
    }
}

const changeValue = (fieldName:string, event) => {
    group.value[fieldName] = event;
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>
<template>
    <div class="container py-4">
        <Loader :actions="['UserGroup.save', 'UserGroup.adminPanelPermissions', 'UserGroup.availableServers', 'UserGroup.availableAddOns']">
            <PageCard v-if="group" :title="isNew?'Add Access Group':'Edit Access Group'">
                <template #CardHeaderButtons>
                    <b-button @click="saveGroup()" variant="outline-primary" title="Save Access Group">
                        <fa icon="floppy-disk" /> 
                        <span v-if="isNew">Create Access Group</span>
                        <span v-else>Save Access Group</span>
                    </b-button>
                </template>
                <template #card-body>
                    <BTabs content-class="mt-3">
                        <BTab title="Group Information" active>
                            <Information
                                :group="group" 
                                :userGroupFormErrors="userGroupFormErrors"
                                @change="changeValue"
                            />
                        </BTab>
                        <BTab title="Admin Panel Permissions">
                            <AdminPanelPermissions 
                                :permissions="group.permissions" 
                                @change="changeValue('permissions', $event)"
                            />
                        </BTab>
                        <!-- 
                        <BTab title="Allowed Servers">
                            <AllowedServers 
                                :servers="group.allowedServers" 
                                @change="changeValue('allowedServers', $event)"
                            />
                        </BTab>
                        -->
                        <BTab title="Available Add-ons">
                            <AvailableAddOns 
                                :addOns="group.availableAddOns" 
                                @change="changeValue('availableAddOns', $event)"
                            />
                        </BTab>
                    </BTabs>              
                </template>
                <template #footer>
                    <div v-if="!isNew" class="text-end"> 
                        Created At: 
                        <Moment :date-u="group.createdAt" format="DD.MM.YYYY" />  
                    </div>
                </template>
            </PageCard>
        </Loader>
    </div>
</template>
<style lang="scss">

</style>
