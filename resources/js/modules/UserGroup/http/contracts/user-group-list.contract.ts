

import { UserGroupListResponseSchema } from '../response-schemas/user-group-list.response-schema';
import { UserGroupListMapper } from '../../mappers/user-group-list.mapper';

export interface UserGroupListInterface
{
    ResponseSchema: UserGroupListResponseSchema,
    Result: UserGroupListMapper,
}



