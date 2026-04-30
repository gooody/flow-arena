
import {useToast} from 'vue-toast-notification';
import DecoratorsExecutor from '../../core/engine/decorators-executor';


function _successHandler<TResponse = any>(successHandler: CallableFunction) {
    return (target: any, propertyName: string, descriptor: TypedPropertyDescriptor<(...args: any[]) => any>) => {
        const originalMethod = descriptor.value;
        descriptor.value = async function (...args: any[]) {
            const {executor} = new DecoratorsExecutor(this, originalMethod).init();
            executor.on('success', function(result) {  
                successHandler(result);
            });            
            return await executor.apply(args);
        };
        return descriptor;
    };
}

export function successPassThroughHandler<TResponse = any>() { 
    return _successHandler(function(data) {
        return data;
    });
}

export function successMessegeToastHandler<TResponse = any>(messege:string) { 
    return _successHandler(function(data) {
        const $toast = useToast();
        $toast.success(messege, {
            position:'top-right',
            duration: 5000,
        });
        return data;
    });
}
 
