import { App } from 'vue';
import Vuex from 'vuex';

type ModuleType = {
  state: object,
  mutations: object,
  actions: object,
  getters: object,
}

export default class StoreManager
{
    private storeModules = {};
    private vuexStore?;
    
    add(alias:string, module:ModuleType) {
        if (this.storeModules[alias]) {
            throw `Store '${alias}' already exists`;
        }
        this.storeModules[alias] = module;
    }
 
    
    attachToVue(vue:App)
    {
        this.vuexStore = new Vuex.Store({
            strict: import.meta.env.NODE_ENV !== 'production',
            modules:this.storeModules,
        });
        vue.use(this.vuexStore);
    }

    getStore() 
    {
        return this.vuexStore;
    }
}