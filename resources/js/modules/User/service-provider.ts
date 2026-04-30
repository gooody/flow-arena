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
        RouteManager.add( '/admin/users', async () => await import('./views/UsersListView.vue' ) )
                .setName("Users");

        RouteManager.add( '/admin/user/:id', async () => await import('./views/UserView.vue' ) )
                .setName("User");

    }

}