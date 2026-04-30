

import { UserGroupAvailableAddOnsResponseSchema } from '../response-schemas/user-group-available-add-ons.response-schema';
import { UserGroupAvailableAddOnsMapper } from '../../mappers/user-group-available-add-ons.mapper';

export interface UserGroupAvailableAddOnsInterface
{
    ResponseSchema: UserGroupAvailableAddOnsResponseSchema,
    Result: UserGroupAvailableAddOnsMapper,
}



