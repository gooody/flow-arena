import { ref } from 'vue';
import { useStore } from 'vuex';
import { 
  UI_MUTATION_SET_BREADCRUMBS,
  UI_GETTER_BREADCRUMBS,
} from '../store/Constants';

export function useBreadcrumb() 
{
    const store = useStore();

    function setBreadcrumbs(...args:string[] ) {
        store.commit(UI_MUTATION_SET_BREADCRUMBS, [
            'Admin',
            ...args
        ]);
    }
  
    function clearBreadcrumbs() {
        store.commit(UI_MUTATION_SET_BREADCRUMBS, []);
    }

    function getBreadcrumbs() {
        return store.getters[UI_GETTER_BREADCRUMBS];
    }

    return {
        setBreadcrumbs,
        clearBreadcrumbs,
        getBreadcrumbs
    }
}
