import { Methods } from '../../core/http.constants';
import { ResultPropsType,} from '../../types/http-result-props.type';
import { MethodType,} from '../../types/http-methods.type';
import type {ExecutorInterfaces} from '../../contracts/executor.contract';
import { QueryParamsInterfaces, UrlStringParams } from '../../contracts/request-params.contract';
import DecoratorsExecutor from '../../core/engine/decorators-executor';

export class RouteExecutor
{
    static executor?:ExecutorInterfaces;

    static setExecutor(executor:ExecutorInterfaces) {
        RouteExecutor.executor = executor;
    }

    static executeRoute<TResponse = any>(route: string, method: MethodType = 'GET', props?: ResultPropsType) {
        return (target: any, propertyName: string, descriptor: TypedPropertyDescriptor<(...args: any[]) => any>) => {
            
            const originalMethod = descriptor.value || function() {};
            descriptor.value = async function(...args: any[]): Promise<TResponse> {
                const {executor, engine} = new DecoratorsExecutor(this, originalMethod).init();
                engine.addResolver(async function (reqSettings) {
                    return await RouteExecutor.executor.execute({
                        route, 
                        method, 
                        props,
                        target,
                        propertyName,
                        reqSettings,
                    }, engine);
                })
                return await executor.apply(args);
            };
            return descriptor;
        };
    }        
}


export function get<TResponse = any>(_route: string, props?: ResultPropsType) { 
    return RouteExecutor.executeRoute(_route, Methods.get, props);
}

export function post<TResponse = any>(_route: string, props?: ResultPropsType) { 
    return RouteExecutor.executeRoute(_route, Methods.post, props);
}

export function put<TResponse = any>(_route: string, props?: ResultPropsType) { 
    return RouteExecutor.executeRoute(_route, Methods.put, props);
}

export function patch<TResponse = any>(_route: string, props?: ResultPropsType) { 
    return RouteExecutor.executeRoute(_route, Methods.patch, props);
}

export function del<TResponse = any>(_route: string, props?: ResultPropsType) { 
    return RouteExecutor.executeRoute(_route, Methods.delete, props);
}
