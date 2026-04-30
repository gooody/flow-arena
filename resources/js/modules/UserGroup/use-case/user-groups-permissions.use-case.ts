

import { ref } from 'vue';
import UserGroupHttp from "../http/user-group.http"

export function UserGroupPermissionsUseCase() 
{
    async function loadAdminPanelPermissionsList() {
        return await new UserGroupHttp().adminPanelPermissions();
    }
  
    return {
      loadAdminPanelPermissionsList,
    }
}

