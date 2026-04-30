

import { UserGroupLoadResponseSchema } from '../response-schemas/user-group-load.response-schema';
import { UserGroupLoadMapper } from '../../mappers/user-group-load.mapper';

export interface UserGroupLoadInterface
{
    ResponseSchema: UserGroupLoadResponseSchema,
    Result: UserGroupLoadMapper,
}



