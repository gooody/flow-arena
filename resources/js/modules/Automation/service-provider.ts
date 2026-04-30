import {
    ManagersType,
    ServiceProviderInterface,
} from '@/core/Contracts/ServiceProviderInterface'

export default class ServiceProvider implements ServiceProviderInterface
{
    register({UseManager, RouteManager, StoreManager}:ManagersType)
    {
        this.registerRoute(RouteManager)
    }
    
    boot({UseManager, RouteManager, StoreManager}:ManagersType)
    { }
    
    registerRoute(RouteManager)
    {
        RouteManager.add( '/admin/automations', async () => await import('./views/AutomationsListView.vue' ) )
                .setName("Automations");
        RouteManager.add( '/admin/automation/:id', async () => await import('./views/AutomationView.vue' ) )
                .setName("Automation");

    }

}