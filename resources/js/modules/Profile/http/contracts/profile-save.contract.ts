


import { SavedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';
import { SaveType } from '../../type'

export interface ProfileSaveInterface
{
    Body: SaveType,
    ResponseSchema: SavedHttpResponseType,
    Result: SavedHttpResponseType,
}
