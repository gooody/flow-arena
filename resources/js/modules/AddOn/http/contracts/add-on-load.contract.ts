


import { AddOnLoadSchema } from '../response-schemas/add-on-load.response-schema';
import { AddOnLoadMapper } from '../../mappers/add-on-load.mapper';

export interface AddOnLoadInterface
{
    ResponseSchema: AddOnLoadSchema,
    Result: AddOnLoadMapper,
}
