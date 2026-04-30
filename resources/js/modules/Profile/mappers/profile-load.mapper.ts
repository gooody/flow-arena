
import type { LoadType, SaveType } from '../type';
import type { ProfileLoadSchema } from '../http/response-schemas/profile-load.response-schema';

export class ProfileLoadMapper implements LoadType, SaveType
{
    constructor(
        public name:string,
        public lastName:string,
        public email:string,
        public password:string = '',
        public password_confirmation:string = '',
    )
    { }
    
    static create(response: ProfileLoadSchema):LoadType {
        return new ProfileLoadMapper(
            response.user.name,
            response.user.lastName,
            response.user.email,
        );
    }
}
