import {
    ManagersType,
    ServiceProviderInterface,
} from '@/core/Contracts/ServiceProviderInterface'

import UiStore from './store/Ui';

export default class ServiceProvider implements ServiceProviderInterface
{
    register({UseManager, RouteManager, StoreManager}:ManagersType)
    {
        this.registerStore(StoreManager)
    }
    
    boot({UseManager, RouteManager, StoreManager}:ManagersType)
    { }

    registerStore(StoreManager)
    {
        StoreManager.add("UI", UiStore);
    }
    
}