

import { CreatedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';
import { UserGroupType } from '../../type'

export interface UserGroupCreateInterface
{
    Body:UserGroupType,
    ResponseSchema: CreatedHttpResponseType,
    Result: CreatedHttpResponseType,
}
