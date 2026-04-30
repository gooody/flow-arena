
import { SavedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';

import {UserType} from '../../type'


export interface UserSaveInterface
{
    Body: UserType,
    ResponseSchema: SavedHttpResponseType,
    Result: SavedHttpResponseType,
}

