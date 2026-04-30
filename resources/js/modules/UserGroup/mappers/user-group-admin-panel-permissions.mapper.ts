



import type {AdminPanelPermissionType} from '../type';
import type {UserGroupAdminPanelPermissionsResponseSchema} from '../http/response-schemas/user-group-admin-panel-permissions.response-schema'

export class UserGroupAdminPanelPermissionsMapper extends Array<AdminPanelPermissionType>
{
    static create(response: UserGroupAdminPanelPermissionsResponseSchema){
        const list = response.permissions.map(
            (item :AdminPanelPermissionType) => ({
                    id:item.id,
                    title:item.title,
                })
            );
        return new UserGroupAdminPanelPermissionsMapper(...list);
    }
}

