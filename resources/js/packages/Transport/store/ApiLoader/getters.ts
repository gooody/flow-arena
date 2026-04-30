
import {
    API_LOADER_GETTER_IS_LOADING,
    API_LOADER_GETTER_LOADER_LOCAL
} from "../Constants";


export default {
    [API_LOADER_GETTER_IS_LOADING]: state => state.isLoading,
    [API_LOADER_GETTER_LOADER_LOCAL]: state => state.loadingLocal,
}
