import {
    ManagersType,
    ServiceProviderInterface,
} from '@/core/Contracts/ServiceProviderInterface'

import Moment from './index.vue';

export default class ServiceProvider implements ServiceProviderInterface
{
    register({UseManager, RouteManager, StoreManager}:ManagersType)
    {
        this.registerUse(UseManager)
    }
    
    boot({UseManager, RouteManager, StoreManager}:ManagersType)
    { }
    
    registerUse(UseManager)
    {
        UseManager.addComponent('Moment', Moment);
    }
    
}