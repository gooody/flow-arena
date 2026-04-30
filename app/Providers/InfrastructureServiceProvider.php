<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class InfrastructureServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        /* 
         * @model: AddOn
         */
        $this->app->bind( 
            \App\Infrastructure\AddOn\Contracts\AddOnInterface::class, 
            \App\Infrastructure\AddOn\Repositories\AddOnRepository::class 
        );

        /* 
         * @model: AutomationAddOn
         */
        $this->app->bind( 
            \App\Infrastructure\AutomationAddOn\Contracts\AutomationAddOnInterface::class, 
            \App\Infrastructure\AutomationAddOn\Repositories\AutomationAddOnRepository::class 
        );

        /* 
         * @model: Automation
         */
        $this->app->bind( 
            \App\Infrastructure\Automation\Contracts\AutomationInterface::class, 
            \App\Infrastructure\Automation\Repositories\AutomationRepository::class 
        );

        /* 
         * @model: UserGroupAddOn
         */
        $this->app->bind( 
            \App\Infrastructure\UserGroupAddOn\Contracts\UserGroupAddOnInterface::class, 
            \App\Infrastructure\UserGroupAddOn\Repositories\UserGroupAddOnRepository::class 
        );

        /* 
         * @model: UserGroupPermission
         */
        $this->app->bind( 
            \App\Infrastructure\UserGroupPermission\Contracts\UserGroupPermissionInterface::class, 
            \App\Infrastructure\UserGroupPermission\Repositories\UserGroupPermissionRepository::class 
        );

        /* 
        * @model: User
        */
        $this->app->bind( 
            \App\Infrastructure\User\Contracts\UserInterface::class, 
            \App\Infrastructure\User\Repositories\UserRepository::class 
        );
        $this->app->bind( 
            \App\Infrastructure\User\Contracts\CurrentUserInterface::class, 
            \App\Infrastructure\User\Repositories\CurrentUserRepository::class 
        );

        /* 
         * @model: AutomationAddOnOption
         */
        $this->app->bind( 
            \App\Infrastructure\AutomationAddOnOption\Contracts\AutomationAddOnOptionInterface::class, 
            \App\Infrastructure\AutomationAddOnOption\Repositories\AutomationAddOnOptionRepository::class 
        );

        /* 
         * @model: AutomationExpansionPoint
         */
        $this->app->bind( 
            \App\Infrastructure\AutomationExpansionPoint\Contracts\AutomationExpansionPointInterface::class, 
            \App\Infrastructure\AutomationExpansionPoint\Repositories\AutomationExpansionPointRepository::class 
        );

        /* 
         * @model: Log
         */
        $this->app->bind( 
            \App\Infrastructure\Log\Contracts\LogInterface::class, 
            \App\Infrastructure\Log\Repositories\LogRepository::class 
        );

        /* 
         * @model: UserGroupMembership
         */
        $this->app->bind( 
            \App\Infrastructure\UserGroupMembership\Contracts\UserGroupMembershipInterface::class, 
            \App\Infrastructure\UserGroupMembership\Repositories\UserGroupMembershipRepository::class 
        );

        /* 
         * @model: UserGroup
         */
        $this->app->bind( 
            \App\Infrastructure\UserGroup\Contracts\UserGroupInterface::class, 
            \App\Infrastructure\UserGroup\Repositories\UserGroupRepository::class 
        );

        /* 
         * @model: UserSetting
         */
        $this->app->bind( 
            \App\Infrastructure\UserSetting\Contracts\UserSettingInterface::class, 
            \App\Infrastructure\UserSetting\Repositories\UserSettingRepository::class
        );

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    { }
}
