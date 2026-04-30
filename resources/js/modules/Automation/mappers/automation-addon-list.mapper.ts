

import type {AddonsType} from '../type';
import type {AutomationAddonListSchema} from '../http/response-schemas/automation-addon-list.response-schema'

export class AutomationAddonListMapper extends Array<AddonsType>
{
    static create(response: AutomationAddonListSchema){

        const list = response.addons.map(
            (item: AddonsType) => ({
                    id:item.id,
                    title:item.title,
                    alias:item.alias,
                    blockType:item.block_type,
                })
            );
        return new AutomationAddonListMapper(...list);
    }
}
