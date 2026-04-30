import EventConstant from './constants/event.constant';
import AbstractEvent from './abstract-event';
import ExpansionPointNodeComponent from '../components/expansion-point-node.component';


export default class AddOnExpansionPointCreate extends AbstractEvent implements EventConstant
{
    constructor (
        private component :ExpansionPointNodeComponent,
    ) 
    { 
        super(); 
    }


    event() :string
    {
        return 'moved:expansion-point';
    }

    getComponent() :ExpansionPointNodeComponent {
        return this.component;
    }
}