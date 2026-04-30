<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, watch, onMounted } from 'vue';
import EasyFormWrapper from "@/packages/EasyFormWrapper/index.vue";
import {LOGIN_FORM_FIELDS} from "../forms/login";
import { useRouter, } from 'vue-router';
import { useLogin, } from '../use-case/login.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'LoginView',
});


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
let router = useRouter();
let loginUseCase = useLogin();


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const form = ref({
    values:{},
    fields:LOGIN_FORM_FIELDS,
    errors:{},
    errorMessage:null,
});

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const onSubmit = async (formValues) => {

    await loginUseCase.submitForm(formValues);
    form.value.errors = loginUseCase.getErrors();
    form.value.errorMessage = loginUseCase.getErrorMessage();
};

</script>
<template>
    <Loader :actions="['Auth.login']" >
        <div class="card login-card shadow-lg">
            <div class="card-body">
                <h4 class="mb-4 text-center">
                    Login
                </h4>
                <EasyFormWrapper 
                    v-model="form.values"
                    :fields="form.fields"
                    :errors="form.errors"
                    :error-message="form.errorMessage"
                    @submit="onSubmit"
                />
            </div>
        </div>
    </Loader>
</template>
<style lang="scss">
body {
  display:flex;
  align-items:center;
  justify-content:center;
  height:100vh;
}
.login-card {
  width:400px;
}
</style>
