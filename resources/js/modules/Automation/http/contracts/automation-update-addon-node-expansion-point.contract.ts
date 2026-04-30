
import { AutomationUpdateExpansionPointsType } from '../../type';
import { UpdatedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';

export interface AutomationUpdateAddOnNodeExpansionPointInterface
{
    Body: AutomationUpdateExpansionPointsType,
    ResponseSchema: UpdatedHttpResponseType,
    Result: UpdatedHttpResponseType,
}
