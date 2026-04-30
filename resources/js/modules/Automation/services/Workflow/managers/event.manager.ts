import type EventConstant  from '../events/constants/event.constant'


export default class EventManager
{
    static singleton?: EventManager = null;
    private events = {};

    static getInstance() {
        if (!EventManager.singleton) {
            EventManager.singleton = new EventManager();
        }
        return EventManager.singleton;
    }

    on(event :string, cb :CallableFunction) {
        this.events[event] = cb;
    }

    emit( eventInstance: EventConstant ){        
        if (this.events[eventInstance.event()]) {
            this.events[eventInstance.event()](eventInstance);
        }
    }
}