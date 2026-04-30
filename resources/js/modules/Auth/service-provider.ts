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
        RouteManager.add( '/login', async () => await import('./views/LoginView.vue' ) )
                .setName("Login")
                .setBeforeEnter((to, from) => {
                        if (window.isLoggedIn) {
                            return {name:"Dashboard"}
                        }
                        return true;
                    });

        RouteManager.add( '/logout', async () => await import('./views/LogoutView.vue' ) )
                .setName("Logout");

    }
    
    
}