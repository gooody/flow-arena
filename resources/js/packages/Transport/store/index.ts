
import Vuex from 'vuex';

import ApiLoader from './ApiLoader/index';
import Ui from './Ui/index';



const modules = {
    ApiLoader,
    Ui,
};


//Vue.use(Vuex);
const vuexStore = new Vuex.Store({
    strict: import.meta.env.NODE_ENV !== 'production',
    modules:modules,
});

//for (let i in modules) {
//    if (modules[i].autoDispatch && modules[i].autoDispatch.length) {
//        for (let ii in modules[i].autoDispatch) {
//            vuexStore.dispatch( modules[i].autoDispatch[ii] );
//        }
//    }
//}

export default vuexStore;














