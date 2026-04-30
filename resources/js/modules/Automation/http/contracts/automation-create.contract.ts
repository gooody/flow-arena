import { NewAutomationType } from '../../type';
import { AutomationCreateAddOnNodeExpansionPointSchema } from '../response-schemas/automation-create-addon-node-expansion-point.response-schema';
import { AutomationCreateMapper } from '../../mappers/automation-create.mapper';

export interface AutomationCreateInterface
{
    ResponseSchema: AutomationCreateAddOnNodeExpansionPointSchema,
    Result: AutomationCreateMapper,
    Body: NewAutomationType
}
