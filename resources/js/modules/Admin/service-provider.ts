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
        RouteManager.add( '/admin', async () => await import('./views/AdminView.vue' ) )
                .setName("Admin")
                .setBeforeEnter((to, from) => {
                        if (!window.isLoggedIn) {
                            return {name:"Login"}
                        }
                        return true;
                    });
    }
    
    
}