



import type {UserGroupListItemType} from '../type';
import type {UserGroupListResponseSchema} from '../http/response-schemas/user-group-list.response-schema'

export class UserGroupListMapper extends Array<UserGroupListItemType>
{
    static create(response: UserGroupListResponseSchema){

        const list = response.list.map(
            (item:UserGroupListItemType) => ({
                    id:item.id,
                    title:item.title,
                })
            );
        return new UserGroupListMapper(...list);
    }
}

