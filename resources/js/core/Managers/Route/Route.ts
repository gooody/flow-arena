import { VueElement } from 'vue';

export default class Route
{
    private name:string
    private redirect:CallableFunction
    private alias:string[]
    private props:boolean|object|CallableFunction
    private meta:object
    private beforeEnter:CallableFunction

    /**
     * @param path #Mandatory. The URL path for this route (e.g., '/dashboard').
     * @param component #The component to render when the route matches.
     */
    constructor(
        private path:string, 
        private component:VueElement, 
    ) 
    {}

    /**
     * Setter for A unique name for the route, useful for programmatic navigation.
     * @param name 
     */
    setName(name:string){
        this.name = name;
        return this;
    }

    /**
     * Where to redirect the user if this route is matched.
     * @param redirect 
     */
    setRedirect(redirect:CallableFunction){
        this.redirect = redirect;
        return this;
    }

    /**
     * Alternative paths that also match this route.
     * @param alias 
     */
    setAlias(alias:string[]){
        this.alias = alias;
        return this;
    }

    /**
     * Controls if route params are passed as props to the component (boolean, Object, or Function).
     * @param props 
     */
    setProps(props:boolean|object|CallableFunction){
        this.props = props;
        return this;
    }

    /**
     * Custom data for the route, often used for breadcrumbs or auth checks.
     * @param meta 
     */
    setMeta(meta:object){
        this.meta = meta;
        return this;
    }

    /**
     * A per-route navigation guard that runs before entering the route.
     * @param beforeEnter 
     */
    setBeforeEnter(beforeEnter:CallableFunction){
        this.beforeEnter = beforeEnter;
        return this;
    }

    build() {
        return {
            component: this.component,
            ... ( typeof this.name !== 'undefined' ? {name: this.name}: {} ),
            ... ( typeof this.redirect !== 'undefined' ? {redirect: this.redirect}: {} ),
            ... ( typeof this.alias !== 'undefined' ? {alias: this.alias}: {} ),
            ... ( typeof this.props !== 'undefined' ? {props: this.props}: {} ),
            ... ( typeof this.meta !== 'undefined' ? {meta: this.meta}: {} ),
            ... ( typeof this.beforeEnter !== 'undefined' ? {beforeEnter: this.beforeEnter}: {} ),
        }
    }
}


