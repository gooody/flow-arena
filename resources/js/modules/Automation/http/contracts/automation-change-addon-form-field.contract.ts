
import { ChangedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';
import { AddonFormFieldType } from '../../type'

export interface AutomationChangeAddonFormFieldInterface
{
    Body: AddonFormFieldType,
    ResponseSchema: ChangedHttpResponseType,
    Result: ChangedHttpResponseType,
}