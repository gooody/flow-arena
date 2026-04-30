



import { UserLoadResponseSchema } from '../response-schemas/user-load.response-schema';
import { UserLoadMapper } from '../../mappers/user-load.mapper';

export interface UserLoadInterface
{
    ResponseSchema: UserLoadResponseSchema,
    Result: UserLoadMapper,
}

