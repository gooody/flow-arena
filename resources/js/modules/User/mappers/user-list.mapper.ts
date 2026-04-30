




import type {UserListItemType} from '../type';
import type {ListResponseSchema} from '../http/response-schemas/list.response-schema'

export class UserListMapper extends Array<UserListItemType>
{
    static create(response: ListResponseSchema){

        const list = response.list.map(
            (item :UserListItemType) => ({
                    id:item.id,
                    name:item.name,
                    lastName:item.lastName,
                    email:item.email,
                })
            );
        return new UserListMapper(...list);
    }
}
