

export type AddOnListItemType = {
    id:number,
    alias:string,
    title:string,
    description:string,
    enabled:boolean,
    image:string,
}

export type AddOnType = {
    id?:number,
    title: string,
    alias: string,
    status: 'enabled'|'disabled',
    image: string,
    language: string,
    description: string,
    version: string,
    createdDate: string,
    lastUpdate: string,
    specifications: SpecificationInterface[],
}

type SpecificationVariableInterface = {
    name: string,
    description: string,
    type: string,
}


export type SpecificationInterface = {
    title:"Input Data",
    variables:SpecificationVariableInterface[],
}
