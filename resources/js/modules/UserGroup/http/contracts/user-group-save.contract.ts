

import { UserGroupSaveResponseSchema } from '../response-schemas/user-group-save.response-schema';
import { SavedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';
import { UserGroupType } from '../../type'

export interface UserGroupSaveInterface
{
    Body:UserGroupType,
    ResponseSchema: UserGroupSaveResponseSchema,
    Result: SavedHttpResponseType,
}



