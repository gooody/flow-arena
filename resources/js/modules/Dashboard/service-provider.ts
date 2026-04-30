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
        RouteManager.add( '/admin/dashboard', async () => await import('./views/DashboardView.vue' ) )
                .setName("Dashboard");
    }
  
}