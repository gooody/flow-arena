

import { AddOnListSchema } from '../response-schemas/add-on-list.response-schema';
import { AddOnListMapper } from '../../mappers/add-on-list.mapper';

export interface AddOnListInterface
{
    ResponseSchema: AddOnListSchema,
    Result: AddOnListMapper,
}
