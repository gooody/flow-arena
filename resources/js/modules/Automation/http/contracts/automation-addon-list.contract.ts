
import { AutomationAddonListSchema } from '../response-schemas/automation-addon-list.response-schema';
import { AutomationAddonListMapper } from '../../mappers/automation-addon-list.mapper';

export interface AutomationAddonListInterface
{
    ResponseSchema: AutomationAddonListSchema,
    Result: AutomationAddonListMapper,
}

