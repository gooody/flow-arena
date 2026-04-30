import { ref } from 'vue'
import { HttpError } from '@/packages/Transport/Http/types/http-error.type';
import AuthHttp from '../http/auth.http';
import type {LoginForm} from '../types';


export function useLogin() {
    let error:HttpError = {};

    const submitForm = async (formValues:LoginForm) => {
        error = {};
        try {
            await new AuthHttp().login(formValues); 
            window.location.href = '/';
        } catch(err) {
            error = err;
        }
    }

    const getErrors = () => {
        return error.errors || [];
    }

    const getErrorMessage = () => {
        return error.message || '';
    }

    return {
        submitForm,
        getErrors,
        getErrorMessage,
    }
}