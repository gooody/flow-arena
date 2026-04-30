

import {
    UI_MUTATION_SET_USER_SETTINGS,
} from "../Constants";

export default {
    [UI_MUTATION_SET_USER_SETTINGS]: (state, {name, value}) => {
        state.settings[name] = value;
    },
}





