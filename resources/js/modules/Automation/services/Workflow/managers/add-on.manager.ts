
//import { Graph, Node} from '@antv/x6';
import WorkflowOrchestrator from '../';
import { useAddOn } from '@/shared/composables/add-on/useAddOn';
import { AutomationNodeType } from '../../../type';
import AddOnNodeComponent from '../components/add-on-node.component';

export default class AddOnManager
{
    private addOnNodes = {};

    constructor( 
        private workflow :WorkflowOrchestrator        
    ) { }

    public add(addOnData :AutomationNodeType|AutomationNodeType[]):this {
        
        if (Array.isArray(addOnData)) {
            for (let _addOnData of addOnData) {
                this.add(<AutomationNodeType>_addOnData);
            }
            return this;
        }

        this.addOnNodes[addOnData.id] = new AddOnNodeComponent(
                this,
                addOnData
            );

        return this;
    }

    getWorkflow() {
        return this.workflow
    }

    getGraphContainer() {
        return this.workflow.getGraphContainer()
    }

    findComponentById(addOnDataId: number) {
        return this.addOnNodes[addOnDataId];
    }
}