import { ref } from 'vue';
import UserHttp from "../http/user.http"

export function UsersUseCase() 
{

    async function loadList() {
        return await new UserHttp().list();
    }
  
    return {
        loadList,
    }
}
