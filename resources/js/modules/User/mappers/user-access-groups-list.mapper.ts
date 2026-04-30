



import type {UserAccessGroupListItemType} from '../type';
import type {UserAccessGroupListItemResponseSchema} from '../http/response-schemas/user-access-groups.response-schema';

export class UserAccessGroupsListMapper extends Array<UserAccessGroupListItemType>
{
    static create(response: UserAccessGroupListItemResponseSchema){

        const list = response.groups.map(
            (item :UserAccessGroupListItemType) => ({
                    id:item.id,
                    title:item.title,
                })
            );
        return new UserAccessGroupsListMapper(...list);
    }
}

