import { get, post, put, del, patch } from '@/packages/Transport/Http/decorators/route/route.decorators';
import { errorPassThroughHandler, errorToastHandler } from '@/packages/Transport/Http/decorators/handlers/error.decorators';
import { resultMapper } from '@/packages/Transport/Http/decorators/transform/mapper.decorators';
import { successPassThroughHandler, successMessegeToastHandler } from '@/packages/Transport/Http/decorators/handlers/success.decorators';
import HttpAbstract from '@/packages/Transport/Http/core/http.abstract';
import type * as Contracts  from './contracts';
import * as Mappers  from '../mappers';


export default class LogHttp extends HttpAbstract
{
    static readonly className: string = "Log";

    /**
     * route prefix
     */
    $prefix():string {
        return 'log';
    }

    /**
     * get a list of Logs
     */
    @get<Contracts.LogListInterface['Response']>('list')
    @resultMapper<Mappers.LogListMapper>(Mappers.LogListMapper)
    @errorToastHandler('There was a problem loading the list of Logs.')
    async list(): Promise<Mappers.LogListMapper> {
        return {} as any;
    }

}
