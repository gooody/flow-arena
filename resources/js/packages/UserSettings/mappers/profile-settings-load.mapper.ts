


import type { ProfileSettingsType } from '../type';
import type { ProfileSettingsLoadResponseSchema } from '../http/response-schemas/profile-settings-load.response-schema'


export class ProfileSettingsLoadMapper
{
    constructor(
        fv:object
    ){
        for (let fName in fv) {
            this[fName] = fv[fName];
        }
    }
    
    static create(response: ProfileSettingsLoadResponseSchema):ProfileSettingsLoadMapper {
        return new ProfileSettingsLoadMapper(response.settings);
    }
}

