

import { ref } from 'vue';
import UserGroupHttp from "../http/user-group.http";

export function UserGroupAvailableAddOnsUseCase() 
{
    async function loadAvailableAddOnsList() {
        return await new UserGroupHttp().availableAddOns();
    }
  
    return {
      loadAvailableAddOnsList,
    }
}

