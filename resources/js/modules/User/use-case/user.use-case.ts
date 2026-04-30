
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router'
import UserHttp from "../http/user.http"
import { UserConstants } from '../constants/user-constants';
import type { UserType } from '../type';

export function UserUseCase() 
{
    const route = useRoute();
    const router = useRouter();
    const id = parseInt(`${route.params.id}`);
    const isUserNew = UserConstants.newUrlKey === route.params.id
    let userFormErrors = ref({});
    

    async function load() {
        return await new UserHttp().load(id);
    }
    
    async function save( data:UserType ) {
        userFormErrors.value = {};
        try{
            if (isUserNew) {
                await new UserHttp().create(data);
            } else {
                await new UserHttp().save(id, data);
            }
            router.push({name:'Users'});

        } catch(err) {
            userFormErrors.value = err;
        }
    }
  
    return {
        load,
        save,
        isUserNew,
        userFormErrors,
    }
}

