

import {API_LOADER_MUTATION_STATUS} from "../Constants";

export default {
    [API_LOADER_MUTATION_STATUS]: (state, resp) => {
        if (resp.local) {
            if ('undefined' === typeof state.loadingLocal[resp.local]) {
                state.loadingLocal[resp.local] = 0;
            }
            state.loadingLocal[resp.local] += resp.isLoading ? 1 : -1;
        }
        state.isLoading += resp.isLoading ? 1 : -1;
    },
}





