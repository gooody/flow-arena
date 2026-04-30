
import { ref } from 'vue';
import UserHttp from "../http/user.http"

export function UserAccessGroupsUseCase() 
{
    async function loadAccessGroups() {
        return await new UserHttp().accessGroups();
    }
    
    return {
        loadAccessGroups,
    }
}
