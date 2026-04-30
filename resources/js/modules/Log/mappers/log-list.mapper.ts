
import type {LogType} from '../type';
import type {LogListResponseSchema} from '../http/response-schemas/log-list.response-schema'

export class LogListMapper extends Array<LogType>
{
    static create(response: LogListResponseSchema){

        const list = response.list.map(
            (item :LogType) => ({
                    id:item.id,
                    status:item.status,
                    date:item.date,
                    automationTitle:item.automationTitle,
                    message:item.message,
                })
            );
        return new LogListMapper(...list);
    }
}
