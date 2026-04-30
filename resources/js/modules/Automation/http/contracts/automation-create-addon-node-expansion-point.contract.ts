
import { AutomationExpansionPointsType } from '../../type';
import { AutomationCreateAddOnNodeExpansionPointSchema } from '../response-schemas/automation-create-addon-node-expansion-point.response-schema';
import { AutomationCreateAddOnNodeExpansionPointMapper } from '../../mappers/automation-create-addon-node-expansion-point.mapper';

export interface AutomationCreateAddOnNodeExpansionPointInterface
{
    Body: AutomationExpansionPointsType,
    ResponseSchema: AutomationCreateAddOnNodeExpansionPointSchema,
    Result: AutomationCreateAddOnNodeExpansionPointMapper,
}
