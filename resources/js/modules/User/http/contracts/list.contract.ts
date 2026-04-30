

import { ListResponseSchema } from '../response-schemas/list.response-schema';
import { UserListMapper } from '../../mappers/user-list.mapper';

export interface UserListInterface
{
    ResponseSchema: ListResponseSchema,
    Result: UserListMapper,
}

