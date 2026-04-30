import {
    API_LOADER_ACTION_AFTER_LOAD_STATUS,
    API_LOADER_MUTATION_STATUS,
} from "../Constants";


export default {
    [API_LOADER_ACTION_AFTER_LOAD_STATUS]: ({commit, dispatch}, local) => {
        commit(API_LOADER_MUTATION_STATUS, { isLoading:false, local:local });
    },
}

