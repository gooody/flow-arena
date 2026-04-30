
import { AutomationLoadSchema } from '../response-schemas/automation-load.response-schema';
import { AutomationLoadMapper } from '../../mappers/automation-load.mapper';

export interface AutomationLoadInterface
{
    ResponseSchema: AutomationLoadSchema,
    Result: AutomationLoadMapper,
}