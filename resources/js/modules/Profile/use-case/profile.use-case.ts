
import { ref } from 'vue';
import ProfileHttp from "../http/profile.http";
import { LoadType, SaveType } from '../type';

export function ProfileUseCase() 
{
    let errors = [];
    let errorMessage = '';

    async function load() :Promise<LoadType> {
        return await new ProfileHttp().get();
    }

    async function save(data :SaveType) {
        errors = [];
        errorMessage = '';
        let result = {};

        try {
            result = await new ProfileHttp().save(data);
        } catch (e) {
            errors = e.errors;
            errorMessage = e.message;
        }         
        return result
    }

    function getErrors() :string[] {
        return errors;
    }
    
    function getErrorMessage():string {
        return errorMessage;
    }
   
    return {
      load,
      save,
      getErrors,
      getErrorMessage,
    }
}
