
import { get, post, put, del, patch } from '@/packages/Transport/Http/decorators/route/route.decorators';
import { errorPassThroughHandler, errorToastHandler } from '@/packages/Transport/Http/decorators/handlers/error.decorators';
import { successPassThroughHandler, successMessegeToastHandler } from '@/packages/Transport/Http/decorators/handlers/success.decorators';
import HttpAbstract from '@/packages/Transport/Http/core/http.abstract';
import type * as Contracts  from './contracts';

export default class AuthHttp extends HttpAbstract
{
    static readonly className: string = "Auth";

    /**
     * route prefix
     */
    $prefix():string {
        return 'auth';
    }

    /**
     * login user
     */
    @post<Contracts.LoginInterface['ResponseSchema']>('login')
    @errorPassThroughHandler()
    @successMessegeToastHandler('Logged in')
    async login(body:Contracts.LoginInterface['Body']): Promise<Contracts.LoginInterface['Result']> {
        return {
            body
        } as any;
    }

    /**
     * logout user
     */
    @post<Contracts.LogoutInterface['ResponseSchema']>('logout')
    @successMessegeToastHandler('Logged out')
	@errorToastHandler('There was a problem with Logged out.')
    async logout(body:Contracts.LogoutInterface['Body']): Promise<Contracts.LogoutInterface['ResponseSchema']> {
        return {
            body
        } as any;
    }

}
