import EventConstant from './constants/event.constant';
import AbstractEvent from './abstract-event';
import AddOnNodeComponent from '../components/add-on-node.component';

export default class AddOnMovedEvent extends AbstractEvent implements EventConstant
{
    constructor (
        private component :AddOnNodeComponent,
    ) 
    { 
        super(); 
    }

    event() :string
    {
        return 'moved:add-on';
    }

    getComponent() :AddOnNodeComponent {
        return this.component;
    }
}