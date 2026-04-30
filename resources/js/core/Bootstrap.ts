import { createApp, App } from 'vue';
import DefaultLayout from './Layouts/Default.vue';
import * as ManagerClasses from './Managers';
import {
    ServiceProviderInterface,
    ManagersType
} from './Contracts/ServiceProviderInterface';

type serviceProvider<T = any> = {
    [modulePath:string]: {default: new (...args: any[]) => T };
};


export default class Bootstrap
{
    private serviceProviders:ServiceProviderInterface[] = [];
    private managers:ManagersType|object = {};
    private vue:App;

    constructor(
        private mountSelector:string
    ) {}


    boot() {
        this.initManagerClasses();
        this.collectServiceProviders();
        this.registerServiceProviders();
        this.initVue();
        this.bootServiceProviders();
        this.mountVue();
    }


    private initVue() {
        this.vue = createApp(DefaultLayout);

        for (let managersName in ManagerClasses) {
            this.managers[managersName].attachToVue(this.vue);
        }   
    }

    private mountVue() {
        this.vue.mount(this.mountSelector);
    }

    private registerServiceProviders():void {
        for (let i in this.serviceProviders) {
            this.registerServiceProvider( this.serviceProviders[i] );
        }        
    }

    private registerServiceProvider(serviceProvider:ServiceProviderInterface):void {
        serviceProvider.register(<ManagersType>this.managers);     
    }
    
    private bootServiceProviders():void {
        for (let i in this.serviceProviders) {
            this.bootServiceProvider( this.serviceProviders[i] );
        }        
    }

    private bootServiceProvider(serviceProvider:ServiceProviderInterface):void {
        serviceProvider.boot(<ManagersType>this.managers);     
    }
    

    private initManagerClasses():void {
        for (let managersName in ManagerClasses) {
            const managerClass = ManagerClasses[managersName];
            const manager = new managerClass();
            this.managers[managersName] = manager;
        }        
    }

    private collectServiceProviders():void {
        const serviceProviders:serviceProvider = {
            ...this.collectCoreServiceProviders(),
            ...this.collectModulesServiceProviders(),
            ...this.collectPackagesServiceProviders(),
            ...this.collectSharedServiceProviders(),
        }

        for (let path in serviceProviders)
        {
            if (new serviceProviders[path].default) {
                this.serviceProviders.push(
                    new serviceProviders[path].default()
                )
            }
        }

    }

    private collectCoreServiceProviders():serviceProvider {
        return import.meta.glob(
            '../core/**/service-provider.ts',
            { eager: true }
        );
    }

    private collectModulesServiceProviders():serviceProvider {
        return import.meta.glob(
            '../modules/**/service-provider.ts',
            { eager: true }
        );
    }

    private collectPackagesServiceProviders():serviceProvider {
        return import.meta.glob(
            '../packages/**/service-provider.ts',
            { eager: true }
        );
    }

    private collectSharedServiceProviders():serviceProvider {
        return import.meta.glob(
            '../shared/**/service-provider.ts',
            { eager: true }
        );
    }
}

