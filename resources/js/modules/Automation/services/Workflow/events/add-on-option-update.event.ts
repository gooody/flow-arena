import EventConstant from './constants/event.constant';
import AbstractEvent from './abstract-event';
import AddOnNodeComponent from '../components/add-on-node.component';

export default class AddOnOptionUpdateEvent extends AbstractEvent implements EventConstant
{
    constructor (
        private option :string,
        private value :string, 
        private component :AddOnNodeComponent
    ) 
    { 
        super(); 
    }


    event() :string {
        return 'update:option:add-on';
    }

    getValue() :string {
        return this.value;
    }

    getOption() :string {
        return this.option;
    }

    getComponent() :AddOnNodeComponent {
        return this.component;
    }

}