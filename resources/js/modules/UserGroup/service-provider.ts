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
        RouteManager.add( '/admin/user-groups', async () => await import('./views/GroupsListView.vue' ) )
                .setName("UserGroups");

        RouteManager.add( '/admin/user-group/:id', async () => await import('./views/GroupView.vue' ) )
                .setName("UserGroup");
    }
    
}