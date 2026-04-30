
import type {AutomationListItemType} from '../type';
import type {AutomationListSchema} from '../http/response-schemas/automation-list.response-schema'

export class AutomationListMapper extends Array<AutomationListItemType>
{
    static create(response: AutomationListSchema){

        const list = response.list.map(
            (item :AutomationListItemType) => ({
                    id:item.id,
                    title:item.title,
                    status:item.status,
                    addOnAlias:item.addOnAlias,
                })
            );
        return new AutomationListMapper(...list);
    }
}