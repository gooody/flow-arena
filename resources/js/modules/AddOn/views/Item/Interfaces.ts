


interface SpecificationVariableInterface {
    name: string,
    description: string,
    type: string,
}


export interface SpecificationInterface {
    title:"Input Data",
    variables:SpecificationVariableInterface[],
}


export interface DataPropInterface {
    id:number,
    alias: string,
    title: string,
    status: 'enabled'|'disabled'|'removed',
    image: string,
    language: string,
    description: string,
    version: string,
    createdDate: string,
    lastUpdate: string,
    specifications: SpecificationInterface[],
}
