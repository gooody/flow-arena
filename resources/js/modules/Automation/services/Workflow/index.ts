import { Graph, Node} from '@antv/x6';

import AddOnManager from './managers/add-on.manager';
import ExpansionPointManager from './managers/expansion-point.manager';
import EventManager from './managers/event.manager';
import AddOnClickEvent from './events/add-on-click.event';
import AddOnMovedEvent from './events/add-on-moved.event';
import ExpansionPointClickEvent from './events/expansion-point-click.event';
import ExpansionPointMovedEvent from './events/expansion-point-moved.event';
import AddOnExpansionPointCreate from './events/add-on-expansion-point-create.event';
import AddAddOnEvent from './events/add-add-on.event';


export default class WorkflowOrchestrator
{
    private graphContainer :Graph; 
    private addOnManager :AddOnManager;
    private expansionPointManager :ExpansionPointManager;
    private eventManager :EventManager;

    constructor(WorkflowContainerRef :HTMLInputElement) {
        
        this.graphContainer = new Graph({
            container: WorkflowContainerRef,
            grid: true,
            scroller: {
                enabled: true,
                //automatically enlarges the area
                autoResize: true,
                //mouse drag
                pannable: true,
            }, 
            mousewheel: {
                enabled: true,
                zoomAtMousePosition: true,
                minScale: 0.6,
                maxScale: 2,
            },
        });
        const width = this.graphContainer.container.clientWidth;
        const height = this.graphContainer.container.clientHeight;
        this.graphContainer.translate(width / 3, height / 6);


        this.eventManager = EventManager.getInstance();
        this.addOnManager = new AddOnManager( this );
        this.expansionPointManager = new ExpansionPointManager( this );
        this.initGraphEvents();
    }

    initGraphEvents() {
        this.graphContainer.on('node:click', ({node}) => {
            const {event} = node.getData();

            if ('add-on' === event.name) {
                new AddOnClickEvent( event.component ).emit();
            }
            
            if ('expansion-point' === event.name) {
                new ExpansionPointClickEvent( event.component ).emit();
            }
        });

        this.graphContainer.on('node:moved', ({node}) => {
            const {event} = node.getData();

            if ('add-on' === event.name) {
                new AddOnMovedEvent( event.component ).emit();
            }
            
            if ('expansion-point' === event.name) {
                new ExpansionPointMovedEvent( event.component ).emit();
            }
        });
    }

    getAddOnManager() {
        return this.addOnManager;
    }
    
    getExpansionPointManager() {
        return this.expansionPointManager;
    }

    getGraphContainer() {
        return this.graphContainer;
    }

    on(event :string, cb :CallableFunction) {
        this.eventManager.on(event, cb);
        return this;
    }

    

  addNewAddon(newAddonId :number, expansionPointComponent) {
        const expansionPointData = expansionPointComponent.getExpansionPointData();
        const {x, y} = expansionPointComponent.getCoordinates();

        new AddAddOnEvent({
                addOnId: newAddonId, 
                expansionPointId: expansionPointComponent.getId(), 
                from: expansionPointData.from, 
                to: expansionPointData.to,
                x: x-60, 
                y: y+150, 
            },
            ({ addOns, expansionPoints }) => {
                expansionPointComponent.delete();
                this.getAddOnManager().add( addOns );
                this.getExpansionPointManager().add( expansionPoints );

                addOns.map(({ id }) => {
                    this.getAddOnManager()
                        .findComponentById( id )
                        .addDefaultExpansionPoint(expansionPointData.to)
                })
            }
        ).emit();
    }

    findExpansionPointsByFrom(fromId: number) {
        return this.expansionPointManager.findExpansionPointsByFrom(fromId)
    }

    deleteExpansionPointsByFrom( fromId: number ) {
        this.findExpansionPointsByFrom(fromId)
                .map( expansionPoint => expansionPoint.delete() );

    }


//    downItems( minY:number, offset:number ):void
//    {
//        for (let id in this.workflowAddOnBlocks) {
//            const grNode = this.workflowAddOnBlocks[id].getGraphNode();
//            const { x,y } = grNode.position();
//            if ( y > minY ) {
//                grNode.setPosition(x,y+offset)
//            }
//        }
//
//        for (let id in this.workflowExpansionPointBlocks) {
//            const grNode = this.workflowExpansionPointBlocks[id].getGraphNode();
//            const { x,y } = grNode.position();
//
//            if ( y > minY ) {
//                grNode.setPosition(x,y+offset)
//            }
//        }
//    }


}
