import {
    ManagersType,
    ServiceProviderInterface,
} from '@/core/Contracts/ServiceProviderInterface'

import UserSettingsStore from './store/UserSettings';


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
        StoreManager.add("UserSettings", UserSettingsStore);
    }
        
    
}