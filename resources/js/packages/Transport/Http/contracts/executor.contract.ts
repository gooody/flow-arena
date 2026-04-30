

import { MethodType,} from '../types/http-methods.type';
import { ResultPropsType,} from '../types/http-result-props.type';
import { QueryParamsInterfaces, } from '../contracts/request-params.contract';
import DecoratorsEngine from '../core/engine/decorators-engine';

type RouteExecuteParams = {
    route: string, 
    method: MethodType, 
    props?: ResultPropsType,
    target: any,
    propertyName: string,
    reqSettings:QueryParamsInterfaces,
}

export interface ExecutorInterfaces {
    execute(executeParams: RouteExecuteParams, decoratorsEngine:DecoratorsEngine)
}






