import { get, post, put, del, patch } from '@/packages/Transport/Http/decorators/route/route.decorators';
import { errorPassThroughHandler, errorToastHandler } from '@/packages/Transport/Http/decorators/handlers/error.decorators';
import { successPassThroughHandler, successMessegeToastHandler } from '@/packages/Transport/Http/decorators/handlers/success.decorators';
import { resultMapper } from '@/packages/Transport/Http/decorators/transform/mapper.decorators';
import HttpAbstract from '@/packages/Transport/Http/core/http.abstract';
import type * as Contracts  from './contracts';
import * as Mappers  from '../mappers';


export default class UserGroupHttp extends HttpAbstract
{
    static readonly className: string = "UserGroup";

    /**
     * route prefix
     */
    $prefix():string {
        return 'user/group';
    }

    /**
     * get a list of UserGroup
     */
    @get<Contracts.UserGroupListInterface['ResponseSchema']>('list')
    @errorToastHandler('There was a problem loading the User Group list.')
    @resultMapper<Contracts.UserGroupListInterface['Result']>(Mappers.UserGroupListMapper)
    async list(): Promise<Contracts.UserGroupListInterface['Result']> {
        return {} as any;
    }

    /**
     * get UserGroup data
     */
    @get<Contracts.UserGroupLoadInterface['ResponseSchema']>('load/{id}')
    @resultMapper<Contracts.UserGroupLoadInterface['Result']>(Mappers.UserGroupLoadMapper)
    @errorToastHandler('There was a problem loading the User Group data.')
    load(id:number): Promise<Contracts.UserGroupLoadInterface['Result']> {
        return {
            params:{
                id,
            }
        } as any;
    }

    /**
     * create UserGroup
     */
    @post<Contracts.UserGroupCreateInterface['ResponseSchema']>('create')
    @errorPassThroughHandler()
    @successMessegeToastHandler('User group created')
    @errorToastHandler('There was a problem with saving User Group data.')
    create(body:Contracts.UserGroupCreateInterface['Body']): Promise<Contracts.UserGroupCreateInterface['Result']> {
        return {
            body
        } as any;
    }

    /**
     * save UserGroup
     */
    @post<Contracts.UserGroupSaveInterface['ResponseSchema']>('save/{id}')
    @errorPassThroughHandler()
    @successMessegeToastHandler('User group saved')       
    save(id:number, body:Contracts.UserGroupSaveInterface['Body']): Promise<Contracts.UserGroupSaveInterface['Result']> {
        return {
            params:{
                id,
            },
            body
        } as any;
    }

    /**
     * get a list of available Add-Ons
     */
    @get<Contracts.UserGroupAvailableAddOnsInterface['ResponseSchema']>('available-add-ons')    
    @errorToastHandler('There was a problem loading the available AddOns list.')
    @resultMapper<Contracts.UserGroupAvailableAddOnsInterface['Result']>(Mappers.UserGroupAvailableAddOnsMapper)
    availableAddOns(): Promise<Contracts.UserGroupAvailableAddOnsInterface['Result']> {
        return {} as any;
    }


    /**
     * get a list of available Servers
     */
    @get<Contracts.UserGroupAvailableServersInterface['ResponseSchema']>('available-servers')    
    @resultMapper<Contracts.UserGroupAvailableServersInterface['Result']>(Mappers.UserGroupAvailableServersMapper)
    @errorToastHandler('There was a problem loading the available Servers list.')
    availableServers(): Promise<Contracts.UserGroupAvailableServersInterface['Result']> {
        return {} as any;
    }

    /**
     * get a list of permissions for admin panel 
     */
    @get<Contracts.UserGroupAdminPanelPermissionsInterface['ResponseSchema']>('admin-panel-permissions')    
    @resultMapper<Contracts.UserGroupAdminPanelPermissionsInterface['Result']>(Mappers.UserGroupAdminPanelPermissionsMapper)
    @errorToastHandler('There was a problem loading the admin-panel permissions list.')
    adminPanelPermissions(): Promise<Contracts.UserGroupAdminPanelPermissionsInterface['Result']> {
        return {} as any;
    }

}
