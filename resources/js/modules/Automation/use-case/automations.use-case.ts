
import { ref } from 'vue';
import AutomationHttp from "../http/automation.http"

export function AutomationsUseCase() 
{
    async function list() {
        return await new AutomationHttp().list();
    }
    
    return {
        list,
    }
}

