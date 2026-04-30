
import { AutomationListSchema } from '../response-schemas/automation-list.response-schema';
import { AutomationLoadMapper } from '../../mappers/automation-load.mapper';

export interface AutomationListInterface
{
    ResponseSchema: AutomationListSchema,
    Result: AutomationLoadMapper,
}
