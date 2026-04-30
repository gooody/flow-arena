



import type {AvailableServerType} from '../type';
import type {UserGroupAvailableServersResponseSchema} from '../http/response-schemas/user-group-available-servers.response-schema'

export class UserGroupAvailableServersMapper extends Array<AvailableServerType>
{
    static create(response: UserGroupAvailableServersResponseSchema){

        const list = response.servers.map(
            (item:AvailableServerType) => ({
                    id:item.id,
                    title:item.title,
                })
            );
        return new UserGroupAvailableServersMapper(...list);
    }
}

