
import { ref } from 'vue';
import LogHttp from "../http/log.http"

export function LogsListUseCase() 
{
    async function loadList() {
        return await new LogHttp().list();
    }
  
    return {
      loadList,
    }
}
