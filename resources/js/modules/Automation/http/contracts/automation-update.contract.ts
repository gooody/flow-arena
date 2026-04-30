
import { UpdatedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';
import { UpdateAutomationType } from '../../type'

export interface AutomationUpdateInterface
{
    Body: UpdateAutomationType,
    ResponseSchema: UpdatedHttpResponseType,
    Result: UpdatedHttpResponseType,
}