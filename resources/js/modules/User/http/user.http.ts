import { get, post, put, del, patch } from '@/packages/Transport/Http/decorators/route/route.decorators';
import { errorPassThroughHandler, errorToastHandler } from '@/packages/Transport/Http/decorators/handlers/error.decorators';
import { successPassThroughHandler, successMessegeToastHandler } from '@/packages/Transport/Http/decorators/handlers/success.decorators';
import { resultMapper } from '@/packages/Transport/Http/decorators/transform/mapper.decorators';
import HttpAbstract from '@/packages/Transport/Http/core/http.abstract';
import type * as Contracts  from './contracts';
import * as Mappers  from '../mappers';

export default class UserHttp extends HttpAbstract
{
    static readonly className: string = "User";

    /**
     * route prefix
     */
    $prefix():string {
        return 'user';
    }

    /**
     * get a list of User
     */
    @get<Contracts.UserListInterface['ResponseSchema']>('list')
    @errorToastHandler('There was a problem loading the User list.')
    @resultMapper<Contracts.UserListInterface['Result']>(Mappers.UserListMapper)
    list(): Promise<Contracts.UserListInterface['Result']> {
        return { 
        } as any;
    }


    /**
     * get UserGroup data
     */
    @get<Contracts.UserLoadInterface['ResponseSchema']>('load/{id}')
    @resultMapper<Contracts.UserLoadInterface['Result']>(Mappers.UserLoadMapper)
    @errorToastHandler('There was a problem loading the User Group list.')
    load(id:number): Promise<Contracts.UserLoadInterface['Result']> {
        return {
            params:{
                id,
            }
        } as any;
    }


    /**
     * save UserGroup
     */
    @post<Contracts.UserCreateInterface['ResponseSchema']>('create')
    @errorPassThroughHandler()
    @successMessegeToastHandler('User created')    
    create(body:Contracts.UserCreateInterface['Body']): Promise<Contracts.UserCreateInterface['ResponseSchema']> {
        return {
            body
        } as any;
    }

    /**
     * save UserGroup
     */
    @post<Contracts.UserSaveInterface['ResponseSchema']>('save/{id}')
    @errorPassThroughHandler()
    @successMessegeToastHandler('User saved')    
    save(id:number, body:Contracts.UserSaveInterface['Body']): Promise<Contracts.UserSaveInterface['ResponseSchema']> {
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
    @get<Contracts.UserAccessGroupsListInterface['ResponseSchema']>('access-groups')    
    @resultMapper<Contracts.UserAccessGroupsListInterface['Result']>(Mappers.UserAccessGroupsListMapper)
    @errorToastHandler('There was a problem loading the available AddOns list.')
    accessGroups(): Promise<Contracts.UserAccessGroupsListInterface['Result']> {
        return {} as any;
    }

}


