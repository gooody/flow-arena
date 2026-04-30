import DecoratorsEngine from './decorators-engine';


export default class DecoratorsExecutor
{
    private isInstanceOfEngine :boolean;
    private engine:DecoratorsEngine;

    constructor(
        private instance :any, 
        private descriptorValue
    ) {
        this.isInstanceOfEngine = this.instance instanceof DecoratorsEngine
        this.engine = DecoratorsEngine.wrap(this.instance);
    }

    init(){
        return {
            executor: this,
            engine: this.engine,
        }
    }

    async apply(args: any[]) {

        // console.log('this.isInstanceOfEngine', this.isInstanceOfEngine, this.instance)

        if (this.isInstanceOfEngine) {
            return await this.descriptorValue.apply(this.engine, args); 
        }

        const resolverArgs = await this.descriptorValue.apply(this.engine, args); 
        return this.engine.runResolver(resolverArgs);
    }

    on(name :string, cb :CallableFunction) {
       this.engine.on(name, cb);
    }    


    getEngine(){
        return this.engine;
    }
}
