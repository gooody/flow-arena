export type NewAutomationType = {
    title: string,
    addOnId: number,
}
export type NewAutomationResponseType = {
    id:number,
}
export type UpdateAutomationType = {
    title: string,
    status: number,
}

export type AutomationType = {
    id: number,
    title: string,
    status: number,
    uniqid: string,
    addOns?: AutomationAddOnsType,
    expansionPoints?: AutomationExpansionPointsType[]
}

export type AutomationListItemType = {
    id: number,
    title: string,
    status: number,
    addOnAlias: string,
}

export type AutomationAddOnsType = {
    [id:number|string]: AutomationNodeType
}

export type AutomationNodeOptionsType = {
    [key:string]: string|number
}


export type AutomationNodeType = { 
    id: number, 
    alias: string, 
    x: number, 
    y: number, 
    values: AutomationNodeOptionsType
//    data:{
//        form:BFormFieldsInterface,
//        values:BFormModelValueInterface
//    },
}

export type AutomationExpansionPointsType = {
    id:number, 
    from?: number, 
    to?: number, 
    aNode: {
        id?: number, 
        x: number, 
        y: number, 
    },
    key?: string,
    label?: string,
};

export type AutomationUpdateExpansionPointsType = {
    key: string,
    label: string
}

export type AddonsType =         {
    "id": number|string,
    "title": string,
    "alias": string,
    "block_type": string,
};

export type NewAutomationAddAddonType = {
    addOnId: number, 
    expansionPointId: number, 
    from: number, 
    to: number, 
    x: number, 
    y: number, 
}

export type AddonFormFieldType = {
    option:string,
    value:string|number,
}





