import EventConstant from './constants/event.constant';
import AbstractEvent from './abstract-event';
import AddOnNodeComponent from '../components/add-on-node.component';

export default class ExpansionPointUpdateEvent extends AbstractEvent implements EventConstant
{
    constructor (
        private key:string, 
        private label:string,
        private component :AddOnNodeComponent
    ) 
    { 
        super(); 
    }


    event() :string {
        return 'update:expansion-point';
    }
    
    getKey() :string {
        return this.key;
    }

    getLabel() :string {
        return this.label;
    }

    getComponent() :AddOnNodeComponent {
        return this.component;
    }

}