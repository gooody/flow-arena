import { get, post, put, del, patch } from '@/packages/Transport/Http/decorators/route/route.decorators';
import { errorPassThroughHandler, errorToastHandler } from '@/packages/Transport/Http/decorators/handlers/error.decorators';
import { resultMapper } from '@/packages/Transport/Http/decorators/transform/mapper.decorators';
import { successPassThroughHandler, successMessegeToastHandler } from '@/packages/Transport/Http/decorators/handlers/success.decorators';
import HttpAbstract from '@/packages/Transport/Http/core/http.abstract';
import type * as Contracts  from './contracts';
import * as Mappers  from '../mappers';

export default class ProfileSettingsHttp extends HttpAbstract
{
    static readonly className: string = "ProfileSettings";

    /**
     * route prefix
     */
    $prefix():string {
        return 'profile/settings';
    }

    /**
     * get all profile settings
     */
    @get<Contracts.ProfileSettingsLoadInterface['ResponseSchema']>('load')
    @resultMapper<Contracts.ProfileSettingsLoadInterface['Result']>(Mappers.ProfileSettingsLoadMapper)
    async load(): Promise<Contracts.ProfileSettingsLoadInterface['Result']> {
        return {} as any;
    }

    /**
     * Update profile setting
     */
    @patch<Contracts.ProfileSettingsChangeInterface['ResponseSchema']>('update')
    @successMessegeToastHandler('Profile setting saved')
    async change(body:Contracts.ProfileSettingsChangeInterface['Body'] ): Promise<Contracts.ProfileSettingsChangeInterface['ResponseSchema']> {
        return {
            body
        } as any;
    }

}
