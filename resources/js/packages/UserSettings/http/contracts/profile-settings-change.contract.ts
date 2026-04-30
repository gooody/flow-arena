
import { UpdatedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';

type ProfileSettingsChangeBodyType = {
    name:string,
    value:string,
}

export interface ProfileSettingsChangeInterface
{
    ResponseSchema: UpdatedHttpResponseType
    Body: ProfileSettingsChangeBodyType
}

