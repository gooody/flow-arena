
import { ProfileSettingsLoadMapper } from '../../mappers/profile-settings-load.mapper'
import { ProfileSettingsLoadResponseSchema } from '../response-schemas/profile-settings-load.response-schema'


export interface ProfileSettingsLoadInterface
{
    ResponseSchema: ProfileSettingsLoadResponseSchema
    Result: ProfileSettingsLoadMapper
}


