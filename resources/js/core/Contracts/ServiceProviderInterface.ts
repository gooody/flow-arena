import {
    UseManager,
    RouteManager,
    StoreManager,
} from '../Managers';

export type ManagersType = {
    UseManager: UseManager,
    RouteManager: RouteManager,
    StoreManager: StoreManager,
}

export interface ServiceProviderInterface
{
    register( managers: ManagersType):void;
    boot( managers: ManagersType):void;
}
