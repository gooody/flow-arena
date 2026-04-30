

import type { UserType, AccessGroupsType, AutomationType } from '../type';
import type { UserLoadResponseSchema } from '../http/response-schemas/user-load.response-schema';

export class UserLoadMapper implements UserType
{
    constructor(
        public name:string,
        public lastName:string,
        public email:string,
        public active:boolean,
        public createdAt:number,
        public accessGroups: AccessGroupsType,
        public automations: AutomationType[],
        public id?:number,
    )
    { }
    
    static create(response: UserLoadResponseSchema):UserType {
        return new UserLoadMapper(
            response.user.name,
            response.user.lastName,
            response.user.email,
            response.user.active,
            response.user.createdAt,
            response.user.accessGroups,
            response.user.automations,
            response.user.id,
        );
    }
}
