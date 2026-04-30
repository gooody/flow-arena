


import type { AddOnType, SpecificationInterface } from '../type';
import type { AddOnLoadSchema } from '../http/response-schemas/add-on-load.response-schema';

export class AddOnLoadMapper implements AddOnType
{
    constructor(
        public id:number,
        public title: string,
        public alias: string,
        public status: 'enabled'|'disabled',
        public image: string,
        public language: string,
        public description: string,
        public version: string,
        public createdDate: string,
        public lastUpdate: string,
        public specifications: SpecificationInterface[],
    )
    { }
    
    static create(response: AddOnLoadSchema):AddOnType {
        return new AddOnLoadMapper(
            response.addon.id,
            response.addon.title,
            response.addon.alias,
            response.addon.status,
            response.addon.image,
            response.addon.language,
            response.addon.description,
            response.addon.version,
            response.addon.createdDate,
            response.addon.lastUpdate,
            response.addon.specifications,
        );
    }
}
