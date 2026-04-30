
type EventsType = {
    [event:string]: CallableFunction[]
}


export default class DecoratorsEngine
{
    private events: EventsType = {};
    private resolver: CallableFunction;

    static wrap(instance) {
        return instance instanceof DecoratorsEngine 
                ? instance
                : new DecoratorsEngine();
    }

    on(name :string, cb :CallableFunction) {
        if (!this.events[name]) {
            this.events[name] = [];
        }
        this.events[name].push(cb);
    }

    emit(name :string, data?:any) {
        if (!this.events[name]) {
            return;
        }

        for (let cb of this.events[name]) {
            cb(data)
        }
    }

    emitOne(name :string, data?:any) {
        if (!this.events[name]) {
            return;
        }
        return this.events[name][0](data);
    }

    ifEventExists(name :string) {
        return !!this.events[name];
    }
    

    addResolver(resolver) {
        this.resolver = resolver;
    }

    runResolver(args) {
        if (!this.resolver) {
            throw Error('Decorators executor not specified');
        }
        return this.resolver(args);
    }
}

