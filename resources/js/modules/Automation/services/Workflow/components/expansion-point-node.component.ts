
import { Graph, Node, } from '@antv/x6';
import ExpansionPointManager from '../managers/expansion-point.manager';
import { AutomationExpansionPointsType } from '../../../type';
import EdgeNode from './nodes/edge.node';
import { WorkflowTypes } from 'virtual:AddOnMiscellaneous';
import * as ExpansionPoints from 'virtual:AddOnMiscellaneous';



export default class ExpansionPointNodeComponent
{
    private node:Node;
    private flowElementComponent:WorkflowTypes.FlowArenaMicroservicesInterface;
    private fromEdge :EdgeNode;

    constructor( 
        private expansionPointManager :ExpansionPointManager,
        private expansionPointData :AutomationExpansionPointsType
    ) {
        this.registerNode()
        this.initNode();
        this.initEdge();
    }

    private registerNode() {
        const flowElement = ExpansionPoints?.ExpansionPointBlock;

        if (!flowElement) {
            return console.error(`Flow Element ExpansionPoint not found`, this.expansionPointData);
        }

        this.flowElementComponent = new flowElement();

        if (!flowElement.isRegistered) {
            Graph.registerNode(this.flowElementComponent.nodeShape, this.flowElementComponent.getNodeDefinition());
            flowElement.isRegistered = true;
        }
    }

    private initNode()
    {
        this.node = this.expansionPointManager.getGraphContainer()
            .addNode({
                shape: this.flowElementComponent.nodeShape, 
                id: 'ep.'+this.expansionPointData.aNode.id,
                x: this.expansionPointData.aNode.x,
                y: this.expansionPointData.aNode.y,
                ... this.flowElementComponent.nodeAdditionalFields(),
                attrs: {
                    body: {
                        cursor: 'pointer',  
                    },
                },
            });
        this.node.setData({
            event: {
                name:'expansion-point',
                component: this,
            }            
        });            
    }


    private initEdge() {
        this.fromEdge = this.addEdge(
            this.expansionPointManager
                    .getWorkflow()
                    .getAddOnManager()
                    .findComponentById(this.expansionPointData.from)
                    .getNode(),
            this.node
        );

        if (this.expansionPointData.label) {
            this.fromEdge.setLabel(this.expansionPointData.label);
        }

        if (this.expansionPointData.to) {
            this.addEdge(
                this.node, 
                this.expansionPointManager
                        .getWorkflow()
                        .getAddOnManager()
                        .findComponentById(this.expansionPointData.to)
                        .getNode(),
            );
        }
    }

    setLabel(label :string){
        this.expansionPointData.label = label;
        this.fromEdge.setLabel( label );
    }

    addEdge(source:Node, target:Node) {
        return new EdgeNode(
            this,
            source,
            target,
        );
    }


    getExpansionPointManager() {
        return this.expansionPointManager;
    }

    getExpansionPointData() {
        return this.expansionPointData
    }


    getId(){
        return this.expansionPointData.id;
    }

    getKey() {
        return this.expansionPointData.key;
    }

    getCoordinates(){
        return this.node.getPosition();
    }

    isDeletable() {
        return !this.expansionPointData.to;
    }

    delete() {
        this.node.remove();
    }
}