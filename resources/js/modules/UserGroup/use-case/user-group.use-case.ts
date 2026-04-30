
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router'
import UserGroupHttp from "../http/user-group.http"
import { UserGroupConstants } from '../constants/user-group';
import type { UserGroupType } from '../type';

export function UserGroupUseCase() 
{
    const route = useRoute();
    const router = useRouter();
    const id = parseInt(`${route.params.id}`);
    const isGroupNew = UserGroupConstants.newUrlKey === route.params.id;
    let userGroupFormErrors = ref({});

    async function load() {
        return await new UserGroupHttp().load(id);
    }
    
    async function save( data:UserGroupType ) {
        userGroupFormErrors.value = {};
        try{        
            if (isGroupNew) {
                await new UserGroupHttp().create(data);    
            } else {
                await new UserGroupHttp().save(id, data);
            }
            router.push({name:'UserGroups'});            

        } catch(err) {
            userGroupFormErrors.value = err;
        }
    }
  
    return {
        load,
        save,
        isGroupNew,
        userGroupFormErrors
    }
}
