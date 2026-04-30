
import fs from 'fs';

const VITE_ADDONS_DATA_JSON_PATH = 'storage/app/private/vite-addons-data.json'

export default function prepareAddOnsVirtualPlugin() {
    const virtualModuleId = 'virtual:AddOn'
    const resolveVirtualModuleId = '\0' + 'virtual:AddOn'

    let addonsData = {};

    return {
        name: 'prepare-addons-virtual-plugin',

        buildStart() {
            if (fs.existsSync(VITE_ADDONS_DATA_JSON_PATH)) {
                addonsData = JSON.parse(
                    fs.readFileSync(VITE_ADDONS_DATA_JSON_PATH, 'utf-8')
                )
            }
        },

        resolveId(id) {
            if (id.startsWith( virtualModuleId )) {
                return '\0' + id
            }
        },

        load(id) {
            if (id.startsWith( resolveVirtualModuleId )) {
                let [,name] = id.split(':');
                let resultCode = `export default function(){ console.log('${id}') } `;

                let importParts = [];
                let exportParts = [];                
                
                switch (name) {
                    case 'AddOnComponents':
                        for(let i in addonsData.components) {
                            let addOn = addonsData.components[i];

                            if (!addOn.frontServiceProvider) {
                                continue;
                            }
                            importParts.push(`import ${addOn.alias}Component from '${addOn.frontServiceProvider}';`)
                            exportParts.push(`${addOn.alias}Component,`)
                        }                        
                        break;
                    case 'AddOnAbstract':
                        for(let varName in addonsData.abstract) {
                            let resource = addonsData.abstract[varName];
                            importParts.push(`import ${varName} from '${resource}';`)
                            exportParts.push(`${varName},`)
                        }                         
                        break;
                    case 'AddOnMiscellaneous':
                        for(let varName in addonsData.miscellaneous) {
                            let resource = addonsData.miscellaneous[varName];
                            importParts.push(`import ${varName} from '${resource}';`)
                            exportParts.push(`${varName},`)
                        }                         
                        break;
                    default:
                        break;
                }
               
                return `${importParts.join("\n")}
                    export {
                        ${exportParts.join("\n")}
                    }
                `;
            }            
        }
    }
}

