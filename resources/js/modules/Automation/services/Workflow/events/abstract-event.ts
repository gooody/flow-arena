import EventManager from '../managers/event.manager';

export default abstract class AbstractEvent
{
    emit() {
        EventManager
            .getInstance()
            .emit(this);
    }
}