import EventConstant from './constants/event.constant';
import AbstractEvent from './abstract-event';
import AddOnNodeComponent from '../components/add-on-node.component';


export default class ExpansionPointDeleteEvent extends AbstractEvent implements EventConstant
{
    constructor (
        private key :string, 
        private component :AddOnNodeComponent
    ) 
    { 
        super(); 
    }

    event() :string {
        return 'delete:expansion-point';
    }
        
    getKey() :string {
        return this.key;
    }

    getComponent() :AddOnNodeComponent {
        return this.component;
    }
    
}