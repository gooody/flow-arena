

<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted, computed } from 'vue';
import { useBreadcrumb } from '@/shared/Breadcrumb/use/useBreadcrumb';
import EasyFormWrapper from "@/packages/EasyFormWrapper/index.vue";
import {PROFILE_FORM_FIELDS} from "../forms/profile";
import { ProfileUseCase } from "../use-case/profile.use-case";

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'ProfileView'
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const {setBreadcrumbs} = useBreadcrumb();
const { load, save, getErrors, getErrorMessage } = ProfileUseCase();

/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const form = ref({
    values:{},
    fields:PROFILE_FORM_FIELDS,
});

/**
 * ----------------------------------------------------------
 * Computed
 * ----------------------------------------------------------
 */
const errors = computed(() => getErrors() );
const errorMessage = computed(() => getErrorMessage() );

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const loadProfile = async (): Promise<void> => {
       form.value.values = await load();
}

const onVueMounted = async () => {
    setBreadcrumbs('Profile')
    await loadProfile();
}

const onSubmit = async (formToSave) => {
    await save({
        name:       formToSave.name,
        lastName:   formToSave.lastName,
        password:   (formToSave.password && '' !== formToSave.password 
                            ?  formToSave.password : undefined),
        password_confirmation: (formToSave.password_confirmation && '' !== formToSave.password_confirmation 
                ?  formToSave.password_confirmation : undefined)
    });    
};  

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)


</script>
<template>
  <main class="ide-main p-4">
    <Loader :actions="['Profile.get', 'Profile.save']" >
        <BCard title="Profile" >
            <EasyFormWrapper 
                v-model="form.values" 
                :fields="form.fields" 
                :errors="errors"
                :errorMessage="errorMessage"
                @submit="onSubmit"
            />            
        </BCard>
    </Loader>
  </main>
</template>
<style lang="scss">

</style>
