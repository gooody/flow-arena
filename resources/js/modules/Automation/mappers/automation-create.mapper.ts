
import type { NewAutomationResponseType } from '../type';
import type { AutomationCreateSchema } from '../http/response-schemas/automation-create.response-schema';

export class AutomationCreateMapper implements NewAutomationResponseType
{
    constructor(
        public id:number,
    )
    { }
    
    static create(response: AutomationCreateSchema):NewAutomationResponseType {
        return new AutomationCreateMapper(
            response.automation.id,
        );
    }
}

