

import {
    UI_MUTATION_SET_BREADCRUMBS,
} from "../Constants";

export default {
    [UI_MUTATION_SET_BREADCRUMBS]: (state, breadcrumbs) => {
        state.breadcrumbs = breadcrumbs;
    },
}





