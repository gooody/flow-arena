
export type AutomationType = {
    id: number,
    title: string,
}

export type AccessGroupsType = string[];

export type UserType = {
    id?:number,
    name:string,
    lastName:string,
    email:string,
    active:boolean,
    createdAt:number,
    accessGroups: AccessGroupsType,
    automations: AutomationType[],
}

export type UserListItemType = {
    id:number,
    name:string,
    lastName:string,
    email:string,    
}

export type UserAccessGroupListItemType = {
    id:string,
    title:string        
}
