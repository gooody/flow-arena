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
        RouteManager.add( '/admin/add-ons', async () => await import('./views/AddOnsListView.vue' ) )
                .setName("AddOns");

        RouteManager.add( '/admin/add-on/:id', async () => await import('./views/AddOnView.vue' ) )
                .setName("AddOn");

    }
    
}