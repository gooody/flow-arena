import EventConstant from './constants/event.constant';
import AbstractEvent from './abstract-event';
import { NewAutomationAddAddonType } from '../../../type';

export default class AddAddOnEvent extends AbstractEvent implements EventConstant
{
    constructor (
        private newAddonData: NewAutomationAddAddonType,
        private callBack: CallableFunction
    ) 
    { 
        super(); 
    }


    event() :string {
        return 'add:add-on';
    }

    getNewAddonData() :NewAutomationAddAddonType {
        return this.newAddonData;
    }

    runCallBack(resultData) :CallableFunction {
        return this.callBack(resultData);
    }
}