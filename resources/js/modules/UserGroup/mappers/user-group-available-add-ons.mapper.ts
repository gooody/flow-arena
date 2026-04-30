



import type {AvailableAddOnType} from '../type';
import type {UserGroupAvailableAddOnsResponseSchema} from '../http/response-schemas/user-group-available-add-ons.response-schema'

export class UserGroupAvailableAddOnsMapper extends Array<AvailableAddOnType>
{
    static create(response: UserGroupAvailableAddOnsResponseSchema){

        const list = response.addOns.map(
            (item:AvailableAddOnType) => ({
                    id:item.id,
                    title:item.title,
                })
            );
        return new UserGroupAvailableAddOnsMapper(...list);
    }
}

