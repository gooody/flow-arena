
import { ref } from 'vue';
import AutomationHttp from '../http/automation.http';

export function AutomationAddOnModalListUseCase() 
{
    async function addonList() {
        return await new AutomationHttp().addonList();
    }
    
    return {
        addonList
    }
}

