import { VueElement, App, Component } from 'vue';


export default class UseManager
{
    private usages = [];
    private components = {};
    
    addUse(module:VueElement) {
        this.usages.push(module);
    }

    addComponent(alias:string, module:Component) {
        if (this.components[alias]) {
            throw `Component '${alias}' already exists`;
        }
        this.components[alias] = module;
    }    

    attachToVue(vue:App)
    {
        for (let usage of this.usages) {
            vue.use(usage);
        }

        for (let alias in this.components) {
            vue.component(alias, this.components[alias]);
        }
    }    
}