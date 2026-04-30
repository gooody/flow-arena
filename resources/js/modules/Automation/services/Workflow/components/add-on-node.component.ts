
import { Graph, Node} from '@antv/x6';
import AddOnManager from '../managers/add-on.manager';
import { AutomationNodeType } from '../../../type';
import { useAddOn } from '@/shared/composables/add-on/useAddOn';
import { WorkflowTypes } from 'virtual:AddOnMiscellaneous';
import AddOnOptionUpdateEvent from '../events/add-on-option-update.event';
import AddOnOptionDeleteEvent from '../events/add-on-option-delete.event';
import ExpansionPointUpdateEvent from '../events/expansion-point-update.event';
import ExpansionPointDeleteEvent from '../events/expansion-point-delete.event';
import AddOnExpansionPointCreate from '../events/add-on-expansion-point-create.event';
import AddOnDeletedEvent from '../events/add-on-deleted.event';


export default class AddOnNodeComponent
{
    private node:Node;
    private flowElementComponent:WorkflowTypes.FlowArenaMicroservicesInterface;

    constructor( 
        private addOnManager :AddOnManager,
        private addOnData :AutomationNodeType
    ) {
        this.registerNode()
        this.initNode();
    }

    private registerNode() {
        const flowElement = useAddOn().getWorkflowBlockByShape(this.addOnData.alias);
        
        if (!flowElement) {
            console.error(`Flow Element ${this.addOnData.alias} not found`, this.addOnData);
        }

        this.flowElementComponent = new flowElement();

        if (!flowElement.isRegistered) {
            Graph.registerNode(this.flowElementComponent.nodeShape, this.flowElementComponent.getNodeDefinition());
            flowElement.isRegistered = true;
        }
    }


    private initNode()
    {
        this.node = this.addOnManager.getGraphContainer()
            .addNode({
                shape: this.addOnData.alias, 
                id: this.addOnData.id,
                x: this.addOnData.x,
                y: this.addOnData.y,
                ... this.flowElementComponent.nodeAdditionalFields(),
                attrs: {
                    body: {
                        cursor: 'pointer',  
                    },
                },
            });
        
        this.node.setData({
            event: {
                name:'add-on',
                component: this,
            }
        });
    }

    getNode() :Node {
        return this.node;
    }

    getFlowElementComponent() {
        return this.flowElementComponent;
    }


    getId() {
        return this.node.id;
    }


    getCoordinates(){
        return this.node.getPosition()
    }

    getAddOnData(){
        return this.addOnData
    }

    getAddOnOptions(){
        return this.addOnData.values
    }

    getChildrenExpansionPointByKey(key :string) {
        for (let expansionPoint of this.getChildrenExpansionPoints()) {
            if (key == expansionPoint.getExpansionPointData().key) {
                return expansionPoint;
            }
        }        
        return null;
    }
    
    // by field 'from' only
    getChildrenExpansionPoints() {
        return this.addOnManager
                .getWorkflow()
                .getExpansionPointManager()
                .findExpansionPointsByFrom( this.getId() );
    }

    // by field 'to' only
    getIncomingExpansionPoints() {
        return this.addOnManager
                .getWorkflow()
                .getExpansionPointManager()
                .findExpansionPointsByTo( this.getId() );
    }

    isDeletable() {
        const incomingExpansionPoints = this.getIncomingExpansionPoints();
        if (!incomingExpansionPoints.length) {
            return false;
        }

        const childrenExpansionPoints = this.getChildrenExpansionPoints();
        let nonDeletableChildCount = 0;
        for (let expansionPoint of childrenExpansionPoints) {
            if (!expansionPoint.isDeletable()) {
                nonDeletableChildCount++;
            }
        }
        return nonDeletableChildCount <= 1
    }

    delete() {
        new AddOnDeletedEvent(this).emit();
        this.node.remove();
        this.addOnManager.getWorkflow().deleteExpansionPointsByFrom( this.getId() )
    }

    updateAddOnOption(key :string, option :string|number) :void {
        this.addOnData.values[key] = option;
        new AddOnOptionUpdateEvent(key, option, this).emit();
    }

    deleteAddOnOption(key :string) :void {
        if (undefined !== this.addOnData.values[key]) {
            delete this.addOnData.values[key];
        }
        new AddOnOptionDeleteEvent(key, this).emit();
    }

    createExpansionPoint( key:string, label:string ) :void {
		let epData = {
                label,
				to: null,
				key: key,
				keyIsNulleble:true,
				... this.flowElementComponent.calculateCoordinatesOfExpansionPoint( this.getCoordinates(), [] )
			}        

        new AddOnExpansionPointCreate(epData, this).emit();
    }

    updateExpansionPoint( key:string, label:string ) :void {
        new ExpansionPointUpdateEvent(key, label, this).emit();
        this.getChildrenExpansionPointByKey(key)?.setLabel(label)
    }

    deleteExpansionPoint( key:string ) :void {
        new ExpansionPointDeleteEvent(key, this).emit()
    }

    isExpansionPointDeletable( key:string ) :boolean {
        if (this.flowElementComponent.getKeyDeletionForbidden().includes(key)) {
            return false;
        }
        return this.getChildrenExpansionPointByKey(key)?.isDeletable();
    }

    // створення нових ExpansionPoint для нового addOn
    addDefaultExpansionPoint(oldExpansionPointTo :number) {
        const flowElement = this.flowElementComponent;

        let defaultNumberOfEP = flowElement.getDefaultNumberOfExpansionPoint();
		let importantKeys = flowElement.getKeyDeletionForbidden();
        let expansionPointBlocksCoordinates = [];
        let coordinates = this.getCoordinates();


		for (let i=0, c=Math.max(importantKeys.length, defaultNumberOfEP); i<c; i++) {
			let epData = {
				to: !i ? oldExpansionPointTo : null,
				key: flowElement.getKey( importantKeys[i], i),
				keyIsNulleble:true,
				... flowElement.calculateCoordinatesOfExpansionPoint( 
                        coordinates,
                        expansionPointBlocksCoordinates
                    )
			}

            //createExpansionPoint
            new AddOnExpansionPointCreate( epData, this ).emit();

			expansionPointBlocksCoordinates.push({
				x: epData.x,
				y: epData.y,
			});
		}        
    }

}