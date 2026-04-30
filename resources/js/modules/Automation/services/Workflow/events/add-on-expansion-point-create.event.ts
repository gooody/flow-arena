import EventConstant from './constants/event.constant';
import AbstractEvent from './abstract-event';
import { AutomationExpansionPointsType } from '../../../type';
import AddOnNodeComponent from '../components/add-on-node.component';

export default class AddOnExpansionPointCreate extends AbstractEvent implements EventConstant
{
    constructor (
        private expansionPointData:AutomationExpansionPointsType,
        private component :AddOnNodeComponent
    ) 
    { 
        super(); 
    }

    event() :string
    {
        return 'create:expansion-point';
    }

    getComponent() {
        return this.component;
    }

    getExpansionPointData() {
        return this.expansionPointData;
    }

}