import { get, post, put, del, patch } from '@/packages/Transport/Http/decorators/route/route.decorators';
import { errorPassThroughHandler, errorToastHandler } from '@/packages/Transport/Http/decorators/handlers/error.decorators';
import { successPassThroughHandler, successMessegeToastHandler } from '@/packages/Transport/Http/decorators/handlers/success.decorators';
import { resultMapper } from '@/packages/Transport/Http/decorators/transform/mapper.decorators';
import HttpAbstract from '@/packages/Transport/Http/core/http.abstract';
import type * as Contracts  from './contracts';
import * as Mappers  from '../mappers';


export default class ProfileHttp extends HttpAbstract
{
    static readonly className: string = "Profile";

    /**
     * route prefix
     */
    $prefix():string {
        return 'profile';
    }

    /**
     * get current user info
     */
    @get<Contracts.ProfileLoadInterface['ResponseSchema']>('')
    @errorToastHandler('There was a problem loading the Profile data.')
    @resultMapper<Contracts.ProfileLoadInterface['Result']>(Mappers.ProfileLoadMapper)
    async get(): Promise<Contracts.ProfileLoadInterface['Result']> {
        return {} as any;
    }

    /**
     * save current user info
     */    
    @patch<Contracts.ProfileSaveInterface['ResponseSchema']>('save')
    @errorPassThroughHandler()
    @successMessegeToastHandler('Profile saved')
    async save( body: Contracts.ProfileSaveInterface['Body']): Promise<Contracts.ProfileSaveInterface['Result']> {
        return { 
            body 
        } as any;
    }
}
