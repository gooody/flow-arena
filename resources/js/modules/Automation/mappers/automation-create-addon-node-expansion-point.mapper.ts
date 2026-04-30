

import type {AutomationExpansionPointsType} from '../type';
import type {AutomationCreateAddOnNodeExpansionPointSchema} from '../http/response-schemas/automation-create-addon-node-expansion-point.response-schema'

export class AutomationCreateAddOnNodeExpansionPointMapper extends Array<AutomationExpansionPointsType>
{
    static create(response: AutomationCreateAddOnNodeExpansionPointSchema){

        const list = (response.automation.expansionPoints||[]).map(
            (item :AutomationExpansionPointsType) => ({
                    id:item.id,
                    from:item.from,
                    to:item.to,
                    aNode:item.aNode,
                    key:item.key,
                    label:item.label,
                })
            );
        return new AutomationCreateAddOnNodeExpansionPointMapper(...list);
    }
}
