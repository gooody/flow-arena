
import { NewAutomationAddAddonType } from '../../type';
import { AutomationAddAddonSchema } from '../response-schemas/automation-add-addon.response-schema';
import { AutomationAddAddonMapper } from '../../mappers/automation-add-addon.mapper';

export interface AutomationAddAddonInterface
{
    Body: NewAutomationAddAddonType,
    ResponseSchema: AutomationAddAddonSchema,
    Result: AutomationAddAddonMapper,
}
