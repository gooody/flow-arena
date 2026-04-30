
import { Graph, Node, Edge} from '@antv/x6';
import AddOnNodeComponent from '../expansion-point-node.component';

export default class EdgeNode
{
    private labelText:string
    private edgeNode:Edge

    constructor(
        private addOnNodeComponent:AddOnNodeComponent,
        private source:Node, 
        private target:Node, 
        
    )
    { 
        this.prepareEdge();
    }

    public setLabel(labelText:string):this {
        this.edgeNode.appendLabel({
                position: {
                    distance: 0.2,
                    args: {
                        keepGradient: true,       // ← робить паралельно edge
                        ensureLegibility: true,   // ← щоб не переверталось
                    },
                    offset: -20,
                },
                markup: [
                    { tagName: 'rect', selector: 'bg' },
                    { tagName: 'text', selector: 'label' },
                ],
                attrs: {
                    bg: {
                        ref: 'label',
                        fill: '#1890ff',
                        strokeWidth: 8,
                        stroke: '#1890ff',
                        rx: 1,
                        ry: 1,
                    },
                    label: {
                        text: labelText,
                        fill: '#333',
                        fontSize: 12,
                        textAnchor: 'middle',
                        textVerticalAnchor: 'middle',
                    },
                },
            });


        return this;
    }

    public prepareEdge():this
    {
        this.edgeNode = this.addOnNodeComponent
            .getExpansionPointManager()
            .getGraphContainer()
            .addEdge({
                source: this.source,
                target: this.target,
                //router: {
                //    name: 'manhattan', // прямі кути
                //},
                connector: {
                    name: 'rounded',   // робить кути трохи заокругленими
                    args: { radius: 8 },
                },
                attrs: {
                    line: {
                    fill: '#FFF',
                    stroke: '#096dd9',
                    strokeWidth: 2,
                    strokeDasharray: '5 5',
                    targetMarker: {
                        name: 'classic',// classic, block, open, diamond, circle
                        size: 18,
                    },
                    },
                }
            });
        return this;
    }

}