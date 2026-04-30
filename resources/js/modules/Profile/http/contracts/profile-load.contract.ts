


import { ProfileLoadSchema } from '../response-schemas/profile-load.response-schema';
import { ProfileLoadMapper } from '../../mappers/profile-load.mapper';

export interface ProfileLoadInterface
{
    ResponseSchema: ProfileLoadSchema,
    Result: ProfileLoadMapper,
}