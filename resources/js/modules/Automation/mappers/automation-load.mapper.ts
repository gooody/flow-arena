
import type { AutomationType, AutomationAddOnsType, AutomationExpansionPointsType } from '../type';
import type { AutomationLoadSchema } from '../http/response-schemas/automation-load.response-schema';

export class AutomationLoadMapper implements AutomationType
{
    constructor(
        public id: number,
        public title: string,
        public status: number,
        public uniqid: string,
        public addOns: AutomationAddOnsType = {},
        public expansionPoints: AutomationExpansionPointsType[] = []
    )
    { }
    
    static create(response: AutomationLoadSchema):AutomationType {
        return new AutomationLoadMapper(
            response.automation.id,
            response.automation.title,
            response.automation.status,
            response.automation.uniqid,
            response.automation.addOns,
            response.automation.expansionPoints,
        );
    }
}
