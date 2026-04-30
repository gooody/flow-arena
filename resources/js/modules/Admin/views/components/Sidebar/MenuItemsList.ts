
export const MENU_ITEMS_LIST = [
    {
        title: 'Dashboard',
        route:  { name: 'Dashboard' }, //'/admin/dashboard'
        aliases:['Profile'],
        icon: 'home',
    },
    {
        title: 'Automations',
        route: { name: 'Automations' }, //'/admin/automations'  
        aliases:['Automation'],
        icon: 'bowl-rice',    
    },
    {
        title: 'Add-ons',
        route: { name: 'AddOns' },
        aliases:['AddOn'],    
        icon: 'microchip',
    },
    //
    // TODO: future addition
    //{
    //    title: 'Servers',
    //    route: { name: 'Servers' },
    //    aliases:['Server']
    //},
    {
        title: 'Log',
        route: { name: 'Logs' },
        aliases:['Logs'],    
        icon: 'check-to-slot',
    },
    {
        title: 'Users',
        icon:'people-group',
        children: [
            {
                title: 'Group',
                route: { name: 'UserGroups' },
                aliases:['UserGroup'],
                icon:'users-viewfinder',
            },
            {
                title: 'Users',
                route: { name: 'Users' },
                aliases:['User'],
                icon:'users',
            },
        ]
    },
]
