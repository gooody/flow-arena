import {
    ManagersType,
    ServiceProviderInterface,
} from '@/core/Contracts/ServiceProviderInterface'

import Loader from './Loader/index.vue';
import ApiLoader from './store/ApiLoader';

import HttpExecutor from './Http/executor/http.executor';
import {RouteExecutor} from './Http/decorators/route/route.decorators';


export default class ServiceProvider implements ServiceProviderInterface
{
    register({UseManager, RouteManager, StoreManager}:ManagersType)
    {
        this.registerUse(UseManager);
        this.registerStore(StoreManager);
    }
    
    boot({UseManager, RouteManager, StoreManager}:ManagersType)
    {
        RouteExecutor.setExecutor( new HttpExecutor( StoreManager.getStore() ) );
    }
    
    registerUse(UseManager)
    {
        UseManager.addComponent('Loader', Loader);
    }
    
    registerStore(StoreManager)
    {
        StoreManager.add("ApiLoader", ApiLoader);
    }
}