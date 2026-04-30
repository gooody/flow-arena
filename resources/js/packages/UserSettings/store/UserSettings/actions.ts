
import ProfileSettingsHttp from '../../http/profile-settings.http'

import {
    UI_ACTION_LOAD_USER_SETTINGS,
    UI_ACTION_UPDATE_USER_SETTINGS_ASYNC,
    UI_MUTATION_SET_USER_SETTINGS,
} from "../Constants";

export default {
    [UI_ACTION_UPDATE_USER_SETTINGS_ASYNC]: async ({commit, dispatch}, {name, value}) => {
        await (new ProfileSettingsHttp().change({name, value}));
       commit(UI_MUTATION_SET_USER_SETTINGS, { name, value });
    },
    [UI_ACTION_LOAD_USER_SETTINGS]: async ({commit, dispatch}) => {
        const settings = await new ProfileSettingsHttp().load();
        for (let name in settings) {
            commit(UI_MUTATION_SET_USER_SETTINGS, {
                name, 
                value: settings[name],
            });
        }
    },
}

