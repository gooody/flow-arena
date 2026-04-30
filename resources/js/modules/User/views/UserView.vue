<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router'
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import Moment from '@/packages/Moment/index.vue';
import PageCard from '@/packages/PageCard/index.vue';
import Information from './User/Information.vue';
import AccessGroups from './User/AccessGroups.vue';
import Automations from './User/Automations.vue';
import { UserUseCase } from '../use-case/user.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'UserView'
})

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */

const route = useRoute()
const {setBreadcrumbs} = useBreadcrumb();
const { load, save, isUserNew, userFormErrors } = UserUseCase();

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const user = ref(null);

/**
 * ----------------------------------------------------------
 * Computed
 * ----------------------------------------------------------
 */
const isNew = computed(() => isUserNew );

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const saveUser = async () => {
    await save(user.value);
}

const loadUser = async () => {
    user.value = await load();
}

const onVueMounted = async () => {
    if (isNew.value) {
        setBreadcrumbs('User', 'New');
        user.value = {
            name:'',
            lastName:'',
            email:'',
            active:true,
            createdAt:0,
            accessGroups:[],
            automations:[],
        }
    }
    else {
        await loadUser();
        setBreadcrumbs('User', user.value.name );
    }
}

const changeValue = (fieldName:string, event) => {
    user.value[fieldName] = event;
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
        <Loader :actions="['User.load', 'User.save', 'User.accessGroups']">
            <PageCard v-if="user" :title="isNew?'Add User':'Edit User'">
                <template #CardHeaderButtons>
                <b-button @click="saveUser()" variant="outline-primary" title="Save Changes">
                    <fa icon="floppy-disk" /> 
                    <span v-if="isNew">Create User</span>
                    <span v-else>Save Changes</span>
                </b-button>
                </template>
                <template #card-body>
                    <BTabs content-class="mt-3">
                        <BTab title="User Information" active>
                            <Information 
                                :user="user" 
                                :userErrors = "userFormErrors"
                                @change="changeValue"
                            />
                        </BTab>
                        <BTab title="Access Groups">
                            <AccessGroups 
                                :accessGroups="user.accessGroups" 
                                @change="changeValue('accessGroups', $event)"
                            />
                        </BTab>
                        <BTab 
                            :disabled="!user?.automations?.length" 
                            title="User Automations"
                        >
                            <Automations :automations="user.automations" />
                        </BTab>
                    </BTabs>              
                </template>
                <template #footer>
                    <div v-if="!isNew" class="text-end"> 
                        Created At: 
                        <Moment :date-u="user.createdAt" format="DD.MM.YYYY" />  
                    </div>
                </template>
            </PageCard>
        </Loader>
    </div>
</template>
<style lang="scss">

</style>
