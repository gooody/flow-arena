import {
    ManagersType,
    ServiceProviderInterface,
} from '@/core/Contracts/ServiceProviderInterface'

import {createBootstrap} from 'bootstrap-vue-next/plugins/createBootstrap';
import ToastPlugin from 'vue-toast-notification';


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
        UseManager.addUse(createBootstrap());
        UseManager.addUse(ToastPlugin);
    }
    
}