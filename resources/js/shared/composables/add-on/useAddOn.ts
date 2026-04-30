
import { ref } from 'vue';
import * as allComponent from 'virtual:AddOnComponents';

import defaultImage from './assets/default-addon-collage.png';


export function useAddOn() 
{
    let workflowBlocks = null;

    function getAddOn( alias:string ) {
        return allComponent[ `${alias}Component` ];
    }
  
    function getAddOnComponent(alias:string) {
        return getAddOn(alias);
    }
    
    function getAddOnCollage(alias:string) {
        const addOnComponent = getAddOn(alias);
        return addOnComponent 
            ? new addOnComponent().getCollage() 
            : defaultImage;
            //: new URL('../assets/add-on/default-addon-collage.png', import.meta.url).href
    }

    function getAddOnOptionsForm(alias:string) {
        const addOnComponent = getAddOn(alias);
        return new addOnComponent().getOptionsForm();
    }


    function _getWorkflowBlockList() {
        if (null !== workflowBlocks) {
            return workflowBlocks;
        }
        workflowBlocks = {};
        for (let componentName in allComponent) {
            for (let block of new allComponent[componentName]().getWorkflowBlocks()) {
                workflowBlocks[block.nodeShape] = block;
            }
        }
        return workflowBlocks;
    }

    function getWorkflowBlockByShape(nodeShape:string) {
        let blocks = _getWorkflowBlockList()
        return blocks[nodeShape];
    }

    function getWorkflowBlockList() {
        return Object.values(_getWorkflowBlockList());
    }


    return {
      getAddOnComponent,
      getAddOnCollage,
      getWorkflowBlockList,
      getAddOnOptionsForm,
      getWorkflowBlockByShape,
    }
}
