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
        RouteManager.add( '/', async () => await import('./views/HomeView.vue' ) )
                .setName("Home")
                .setBeforeEnter((to, from) => { return {name:"Login"}  });
                
    }
    

}