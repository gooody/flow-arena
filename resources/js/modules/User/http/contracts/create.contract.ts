
import { CreatedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';

import {UserType} from '../../type'


export interface UserCreateInterface
{
    Body: UserType,
    ResponseSchema: CreatedHttpResponseType,
    Result: CreatedHttpResponseType,
}

