
import type {AutomationNodeType, AutomationExpansionPointsType} from '../type';
import type {AutomationAddAddonSchema} from '../http/response-schemas/automation-add-addon.response-schema'

export class AutomationAddAddonMapper 
{
    constructor(
        public addOns?: AutomationNodeType[],
        public expansionPoints?: AutomationExpansionPointsType[]
    )
    { }
    
    static create(response: AutomationAddAddonSchema):AutomationAddAddonMapper {
        return new AutomationAddAddonMapper(
            response.automation.addOns,
            response.automation.expansionPoints,
        );
    }
}

