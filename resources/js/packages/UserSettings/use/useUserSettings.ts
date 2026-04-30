import { ref } from 'vue';
import { useStore } from 'vuex';
import { 
    UI_GETTER_USER_SETTINGS,
    UI_ACTION_LOAD_USER_SETTINGS,
    UI_ACTION_UPDATE_USER_SETTINGS_ASYNC,
} from '../store/Constants';

export function useUserSettings( settingName?:string ) 
{
    const store = useStore();

    async function loadSettings() {
        await store.dispatch(UI_ACTION_LOAD_USER_SETTINGS);
    }

    function getValue(defaultValue) {
        return store.getters[UI_GETTER_USER_SETTINGS](settingName, defaultValue);
    }

    function setValue(value) {
        store.dispatch(UI_ACTION_UPDATE_USER_SETTINGS_ASYNC, {
            name: settingName,
            value
        });
    }

    if (!settingName) {
        return {
            loadSettings,
        }
    }

    return {
        getValue,
        setValue,
    }
}
