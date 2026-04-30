
import { ChangedHttpResponseType } from '@/core/Contracts/HttpResponseTypes';


type Body = {
	id: number|string,
	data: {
		x:number,
		y:number,
	}
}

export interface AutomationChangeAddonPositionInterface
{
    Body: Body,
    ResponseSchema: ChangedHttpResponseType,
    Result: ChangedHttpResponseType,
}