


import type {AddOnType, AddOnListItemType} from '../type';
import type {AddOnListSchema} from '../http/response-schemas/add-on-list.response-schema'

export class AddOnListMapper extends Array<AddOnType>
{
    static create(response: AddOnListSchema){

        const list = response.list.map(
            (item:AddOnListItemType) => ({
                    id:item.id,
                    alias:item.alias,
                    title:item.title,
                    description:item.description,
                    enabled:item.enabled,
                    image:item.image,
                })
            );
        return new AddOnListMapper(...list);
    }
}
