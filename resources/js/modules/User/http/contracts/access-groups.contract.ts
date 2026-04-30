

import { UserAccessGroupListItemResponseSchema } from '../response-schemas/user-access-groups.response-schema';
import { UserAccessGroupsListMapper } from '../../mappers/user-access-groups-list.mapper';

export interface UserAccessGroupsListInterface
{
    ResponseSchema: UserAccessGroupListItemResponseSchema,
    Result: UserAccessGroupsListMapper,
}

