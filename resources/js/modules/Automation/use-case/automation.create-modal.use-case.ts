
import { ref } from 'vue';
import AutomationHttp from '../http/automation.http';

export function AutomationCreateModalUseCase() 
{
    async function create(
        title :string,
        addOnId :number,
    ) {
        return await new AutomationHttp().create({ title, addOnId });
    }
    
    return {
        create
    }
}

