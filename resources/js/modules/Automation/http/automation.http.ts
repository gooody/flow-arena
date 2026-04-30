import { get, post, put, del, patch } from '@/packages/Transport/Http/decorators/route/route.decorators';
import { errorPassThroughHandler, errorToastHandler } from '@/packages/Transport/Http/decorators/handlers/error.decorators';
import { successPassThroughHandler, successMessegeToastHandler } from '@/packages/Transport/Http/decorators/handlers/success.decorators';
import { resultMapper } from '@/packages/Transport/Http/decorators/transform/mapper.decorators';
import HttpAbstract from '@/packages/Transport/Http/core/http.abstract';
import type * as Contracts  from './contracts';
import * as Mappers  from '../mappers';


export default class AutomationHttp extends HttpAbstract
{
    static readonly className: string = "Automation";

    /**
     * route prefix
     */
    $prefix():string {
        return 'automation';
    }

    /** 
     * create Automation
     */
    @post<Contracts.AutomationCreateInterface['ResponseSchema']>('create')
    @errorPassThroughHandler()
    @resultMapper<Contracts.AutomationCreateInterface['Result']>(Mappers.AutomationCreateMapper)
    async create(body:Contracts.AutomationCreateInterface['Body']): Promise<Contracts.AutomationCreateInterface['Result']> {
        return {
            body
        } as any;
    }

    /**
     * get a list of Automations
     */
    @get<Contracts.AutomationListInterface['ResponseSchema']>('list')
    @errorToastHandler('There was a problem loading the list of automations.')
    @resultMapper<Contracts.AutomationListInterface['Result']>(Mappers.AutomationListMapper)
    async list(): Promise<Contracts.AutomationListInterface['Result']> {
        return {} as any;
    }

    /**
     * get a list of Addons
     */
    @get<Contracts.AutomationAddonListInterface['ResponseSchema']>('addon-list')
    @resultMapper<Contracts.AutomationAddonListInterface['Result']>(Mappers.AutomationAddonListMapper)
    @errorToastHandler('There was a problem loading the of Addon list.')
    async addonList(): Promise<Contracts.AutomationAddonListInterface['Result']> {
        return {} as any;
    }

    /**
     * loading Automation data
     */
    @get<Contracts.AutomationLoadInterface['ResponseSchema']>('load/{id}')
    @resultMapper<Contracts.AutomationLoadInterface['Result']>(Mappers.AutomationLoadMapper)
    @errorToastHandler('There was a problem loading the Automation data.')
    async load(id:number): Promise<Contracts.AutomationLoadInterface['Result']> {
        return {
            params: {
                id
            },
        } as any;
    }

    /**
     * update Automation data
     */
    @patch<Contracts.AutomationUpdateInterface['ResponseSchema']>('update/{id}')
    @errorToastHandler('There was a problem updating automation data.')
    async update(id:number, body:Contracts.AutomationUpdateInterface['Body']): Promise<Contracts.AutomationUpdateInterface['Result']> {
        return {
            params: {
                id
            },
            body
        } as any;
    }

    /**
     * add new add-on node to Automation
     */
    @post<Contracts.AutomationAddAddonInterface['ResponseSchema']>('add/{id}/addon')
    @resultMapper<Contracts.AutomationAddAddonInterface['Result']>(Mappers.AutomationAddAddonMapper)
    @errorToastHandler('There was a problem adding node to automation.')
    async addAddon(id:number, body:Contracts.AutomationAddAddonInterface['Body']): Promise<Contracts.AutomationAddAddonInterface['Result']> {
        return {
            params: {
                id
            },
            body,
        } as any;
    }

    /**
     * change add-on node position
     */
    @patch<Contracts.AutomationChangeAddonPositionInterface['ResponseSchema']>('change/{id}/addon-position')
    @errorToastHandler('There was a problem saving the new node position.')
    async changeAddonPosition(
                id:number, 
                body:Contracts.AutomationChangeAddonPositionInterface['Body']
        ): Promise<Contracts.AutomationChangeAddonPositionInterface['Result']> {
        return {
            params: {
                id
            },
            body,
        } as any;
    }

    /**
     * change expansion point position
     */
    @patch<Contracts.AutomationChangeExpansionPointPositionInterface['ResponseSchema']>('change/{id}/expansion-point-position')
    @errorToastHandler('There was a problem saving the new node position.')
    async changeExpansionPointPosition(
                id:number, 
                body:Contracts.AutomationChangeExpansionPointPositionInterface['Body']
        ): Promise<Contracts.AutomationChangeExpansionPointPositionInterface['Result']> {
        return {
            params: {
                id
            },
            body,
        } as any;
    }


    /**
     * change addon option
     */
    @errorToastHandler('There was a problem saving the option.')
    @patch<Contracts.AutomationChangeAddonFormFieldInterface['ResponseSchema']>('change/{id}/addon/{addonId}/form-field')
    async changeAddonFormField(
                id:number, 
                addonId:number|string, 
                body:Contracts.AutomationChangeAddonFormFieldInterface['Body']
        ): Promise<Contracts.AutomationChangeAddonFormFieldInterface['Result']> {
        return {
            params: {
                id,
                addonId
            },
            body,
        } as any;
    }


    /**
     * delete addon option
     */
    @errorToastHandler('There was a problem deleting the option.')
    @del<Contracts.AutomationDeleteAddonFormFieldInterface['ResponseSchema']>('delete/{id}/addon/{addonId}/form-field/{option}')
    async deleteAddonFormField(
                id:number, 
                addonId:number|string, 
                option:string
        ): Promise<Contracts.AutomationDeleteAddonFormFieldInterface['Result']> {
        return {
            params: {
                id,
                addonId,
                option,
            },
        } as any;
    }

    /**
     * delete add-on node from Automation
     */
    @del<Contracts.AutomationDeleteAddOnInterface['ResponseSchema']>('delete/{id}/addon/{addonId}')
    @errorToastHandler('There was a problem deleting the node.')
    async deleteAddOn(
                id:number, 
                addonId:number
        ): Promise<Contracts.AutomationDeleteAddOnInterface['Result']> {
        return {
            params: {
                id,
                addonId
            },
        } as any;
    }


    /**
     * Create add-on node ExpansionPoint
     */
    @post<Contracts.AutomationCreateAddOnNodeExpansionPointInterface['ResponseSchema']>('{automationId}/addon/{addonId}/create-expansion-point')
    @resultMapper<Contracts.AutomationCreateAddOnNodeExpansionPointInterface['Result']>(Mappers.AutomationCreateAddOnNodeExpansionPointMapper)
    @errorToastHandler('There was a problem creating automation node.')
    async createExpansionPoint(
                automationId:string|number, 
                addonId:string|number, 
                body:Contracts.AutomationCreateAddOnNodeExpansionPointInterface['Body']
        ): Promise<Contracts.AutomationCreateAddOnNodeExpansionPointInterface['Result']> {
        return {
            params: {
                automationId,
                addonId
            },
            body,
        } as any;
    }


    /**
     * Update add-on node ExpansionPoint label
     */
    @post<Contracts.AutomationUpdateAddOnNodeExpansionPointInterface['ResponseSchema']>('{automationId}/addon/{addonId}/update-expansion-point')
    @errorToastHandler('There was a problem saving the node data.')
    async updateExpansionPoint(
                automationId:string|number, 
                addonId:string|number, 
                body:Contracts.AutomationUpdateAddOnNodeExpansionPointInterface['Body']
        ): Promise<Contracts.AutomationUpdateAddOnNodeExpansionPointInterface['Result']> {
        return {
            params: {
                automationId,
                addonId
            },
            body,
        } as any;
    }


    /**
     * Delete add-on node ExpansionPoint
     */
	@errorToastHandler('There was a problem deleting the node.')
    @del<Contracts.AutomationDeleteAddOnNodeExpansionPointInterface['ResponseSchema']>('{automationId}/addon/{addonId}/delete-expansion-point/{key}')
    async deleteExpansionPoint(
                automationId:string|number, 
                addonId:string|number, 
                key:string
        ): Promise<Contracts.AutomationDeleteAddOnNodeExpansionPointInterface['Result']> {
        return {
            params: {
                automationId,
                addonId,
                key,
            },
        } as any;
    }

}

