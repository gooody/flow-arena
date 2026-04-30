import { get, post, put, del, patch } from '@/packages/Transport/Http/decorators/route/route.decorators';
import { errorPassThroughHandler, errorToastHandler } from '@/packages/Transport/Http/decorators/handlers/error.decorators';
import { successPassThroughHandler, successMessegeToastHandler } from '@/packages/Transport/Http/decorators/handlers/success.decorators';
import { resultMapper } from '@/packages/Transport/Http/decorators/transform/mapper.decorators';
import HttpAbstract from '@/packages/Transport/Http/core/http.abstract';
import type * as Contracts  from './contracts';
import * as Mappers  from '../mappers';


export default class AddOnHttp extends HttpAbstract
{
    static readonly className: string = "AddOn";

    /**
     * route prefix
     */
    $prefix():string {
        return 'add-on';
    }

    /**
     * get a list of Add-ons
     */
    @get<Contracts.AddOnListInterface['ResponseSchema']>('list')
    @resultMapper<Contracts.AddOnListInterface['Result']>(Mappers.AddOnListMapper)
    @errorToastHandler('There was a problem loading the AddOn list.')
    async list(): Promise<Contracts.AddOnListInterface['Result']> {
        return {} as any;
    }

    /**
     * loading Add-on information
     */
    @get<Contracts.AddOnLoadInterface['ResponseSchema']>('load/{id}')
    @resultMapper<Contracts.AddOnLoadInterface['Result']>(Mappers.AddOnLoadMapper)
    @errorToastHandler('There was a problem loading the AddOn data.')
    async load(id:number): Promise<Contracts.AddOnLoadInterface['Result']> {
        return {
            params: {
                id
            },
        } as any;
    }

    /**
     * Add-on status change
     */
    @patch<Contracts.AddOnChangeStatusInterface['ResponseSchema']>('status-change/{id}')
	@errorToastHandler('There was a problem changing the AddOn status.')
    @successMessegeToastHandler('AddOn status changed successfully')
    async changeStatus(id:number, status:string): Promise<Contracts.AddOnChangeStatusInterface['Result']> {
        return {
            params: {
                id
            },
            body: {
                status
            },
        } as any;
    }

}
