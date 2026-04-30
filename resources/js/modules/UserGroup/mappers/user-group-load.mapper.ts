


import type { UserGroupType } from '../type';
import type { UserGroupLoadResponseSchema } from '../http/response-schemas/user-group-load.response-schema';

export class UserGroupLoadMapper implements UserGroupType
{
    constructor(
        public title:string,
        public active:boolean,
        public createdAt:number,
        public allowedServers:string[],
        public permissions:string[],
        public availableAddOns:string[],
        public id?:number
    )
    { }
    
    static create(response: UserGroupLoadResponseSchema):UserGroupType {
        return new UserGroupLoadMapper(
            response.group.title,
            response.group.active,
            response.group.createdAt,
            response.group.allowedServers,
            response.group.permissions,
            response.group.availableAddOns,
            response.group.id
        );
    }
}
