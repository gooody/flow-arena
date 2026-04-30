//import { Graph, Node} from '@antv/x6';
import WorkflowOrchestrator from '../';
import { AutomationExpansionPointsType } from '../../../type';
import ExpansionPointNodeComponent from '../components/expansion-point-node.component';

export default class ExpansionPointManager
{
    private expansionPointNodes = {};

    constructor( 
        private workflow :WorkflowOrchestrator
    ) {}

    public add(expansionPointData :AutomationExpansionPointsType|AutomationExpansionPointsType[]) {

        if (Array.isArray(expansionPointData)) {
            for (let _expansionPointData of expansionPointData) {
                this.add(<AutomationExpansionPointsType>_expansionPointData);
            }
            return this;
        }

        this.expansionPointNodes[expansionPointData.id] = new ExpansionPointNodeComponent(
            this,
            expansionPointData
        );
    }

    getGraphContainer() {
        return this.workflow.getGraphContainer()
    }

    getWorkflow() {
        return this.workflow;
    }

    findExpansionPointsByFrom(forId: number) :ExpansionPointNodeComponent[] {
        return Object.values(this.expansionPointNodes)
                .filter( 
                    (expansionPoint :ExpansionPointNodeComponent) => forId == expansionPoint.getExpansionPointData().from 
                );
    }

    findExpansionPointsByTo(forId: number) :ExpansionPointNodeComponent[] {
        return Object.values(this.expansionPointNodes)
                .filter( 
                    (expansionPoint :ExpansionPointNodeComponent) => forId == expansionPoint.getExpansionPointData().to 
                );
    }

}