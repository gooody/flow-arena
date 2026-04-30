
import { ref } from 'vue';
import UserGroupHttp from "../http/user-group.http"

export function UserGroupsUseCase() 
{
    async function loadList() {
        return await new UserGroupHttp().list();
    }
  
    return {
      loadList,
    }
}
