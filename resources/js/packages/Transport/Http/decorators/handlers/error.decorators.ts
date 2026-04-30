
import {useToast} from 'vue-toast-notification';
import DecoratorsExecutor from '../../core/engine/decorators-executor';

function errHandler<TResponse = any>(errorHandler: CallableFunction) {
    return (target: any, propertyName: string, descriptor: TypedPropertyDescriptor<(...args: any[]) => any>) => {
        const originalMethod = descriptor.value;
        descriptor.value = async function (...args: any[]) {
            try{
                const {executor} = new DecoratorsExecutor(this, originalMethod).init();
                executor.on('error', function(err) {  
                    return errorHandler(err)
                });
                return await executor.apply(args);

            }catch(err) {
                return errorHandler(err);
            }
        };
        return descriptor;
    };
}



export function errorPassThroughHandler<TResponse = any>() { 
    return errHandler(function(messege) {
        throw messege;
    });
}


export function errorToastHandler<TResponse = any>(messege:string) { 
    return errHandler(function(err) {
        const $toast = useToast();
        console.log('err', err)
        $toast.error(messege, {
            position:'top-right',
            duration: 5000,
        });
        return messege;
    });
}
 
