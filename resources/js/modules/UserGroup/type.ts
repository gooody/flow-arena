

export type UserGroupListItemType = {
    id:number,
    title: string,
}


export type UserGroupType {
    id?:number,
    title:string,
    active:boolean,
    createdAt:number,
    allowedServers:string[],
    permissions:string[],
    availableAddOns:string[],
}


export type AvailableAddOnType = {
    id:string,
    title:string        
}

export type AvailableServerType = {
    id:string,
    title:string        
}

export type AdminPanelPermissionType = {
    id:string,
    title:string        
}