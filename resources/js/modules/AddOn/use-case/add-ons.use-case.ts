
import { ref } from 'vue';
import AddOnHttp from "../http/add-on.http"

export function AddOnsUseCase() 
{

    async function list() {
        return await new AddOnHttp().list();
    }
    
    return {
        list,
    }
}

