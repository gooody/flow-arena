
import { ref } from 'vue';
import { useRoute } from 'vue-router'
import AddOnHttp from "../http/add-on.http"


export function AddOnUseCase() 
{
    const route = useRoute();
    const id = parseInt(`${route.params.id}`);
    

    async function load() {
        return await new AddOnHttp().load(id);
    }
    
    async function chengeStatus( status:string ) {
        return await new AddOnHttp().changeStatus(id, status);
    }
  
    function userFormErrors(){
        return _userFormErrors;
    }

    return {
        load,
        chengeStatus,
    }
}

