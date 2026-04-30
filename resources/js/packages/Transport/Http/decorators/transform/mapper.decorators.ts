
import {useToast} from 'vue-toast-notification';
import DecoratorsExecutor from '../../core/engine/decorators-executor';


function _mapper<TResponse = any>(transformer: CallableFunction) {
    return (target: any, propertyName: string, descriptor: TypedPropertyDescriptor<(...args: any[]) => any>) => {
        const originalMethod = descriptor.value;
        descriptor.value = async function (...args: any[]) {
            const {executor} = new DecoratorsExecutor(this, originalMethod).init();

            executor.on('transform', function(result) {  
                return transformer(result)
            });     

            return await executor.apply(args);

            //let originalResult = await (originalMethod.apply(this, args));
            //originalResult.__resultTransformer = transformer;
            //return originalResult;

        };
        return descriptor;
    };
}


export function resultMapper<TResponse = any>(mapperClass) { 
    return _mapper(function(data) {
        return mapperClass.create(data);
    });
}
 
