

import { UserGroupAvailableServersResponseSchema } from '../response-schemas/user-group-available-servers.response-schema';
import { UserGroupAvailableServersMapper } from '../../mappers/user-group-available-servers.mapper';

export interface UserGroupAvailableServersInterface
{
    ResponseSchema: UserGroupAvailableServersResponseSchema,
    Result: UserGroupAvailableServersMapper,
}



