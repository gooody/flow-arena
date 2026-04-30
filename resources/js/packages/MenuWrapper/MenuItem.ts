
import { useRoute, RouteLocationRaw } from 'vue-router';
import MenuWrapper from './MenuWrapper';
import { MenuDataType } from './types';

export default class MenuItem
{
    /**
     * Parent class
     * @type MenuWrapper
     */
    private parent:MenuWrapper; 

    /**
     * Menu item title
     * @type string
     */
    private title:string;
    

    /**
     * Menu item icon
     * @type string
     */
    private icon:string;
    
    /**
     * Menu item route
     * @type RouteLocationRaw
     */
    private route?:RouteLocationRaw;
    
    /**
     * List of alternative route names, when selected this menu item is considered active
     * @type string[]
     */
    private aliases?:string[];

    /**
     * Menu children (submenus)
     * @type MenuWrapper
     */
    private children:MenuWrapper;
    
    /**
     * Activity status
     * @type boolean
     */
    private isActiv:boolean = false;

    /**
     * @param parent:MenuWrapper 
     * @param menuData:MenuDataType 
     * @param level:number 
     */
    constructor(parent:MenuWrapper, menuData:MenuDataType, level:number)
    {
        const nextLevel = level+1
        this.parent = parent;
        this.title = menuData.title;
        this.icon = menuData.icon;
        this.aliases = menuData.aliases||[];
        this.route = menuData.route||'';
        if (menuData.children) {
            this.children = new MenuWrapper(menuData.children, nextLevel, parent, this);
        }        
        this.checkRoute();
    }

    /**
     * Сhecking the current route for an equivalent to this menu item
     */
    checkRoute()
    {
        const route = useRoute()
        if ( 
            ('string' !== typeof this.route && (this.route?.name && this.route?.name === route?.name)) 
            || route.fullPath === this.route
            || ( route?.name && this.aliases.includes(route?.name) )
        ) {
            this.click();
        }
    }

    /**
     * Activation the current menu item
     */
    activate():void
    {
        this.isActiv = true;
    }
    
    /**
     * Deactivation the current menu item
     */    
    deactivate():void
    {
        this.isActiv = false;
    }

    /**
     * Getter for Title
     * @returns string
     */
    getTitle():string
    {
        return this.title;
    }

    /**
     * Check if there is an icon for this menu item
     * @returns string
     */
    isIcon():boolean
    {
        return !!this.icon;
    }

    /**
     * Getter for Icon
     * @returns string
     */
    getIcon():string
    {
        return this.icon;
    }

    /**
     * Getter for Route
     * @returns RouteLocationRaw
     */
    getRoute():RouteLocationRaw
    {
        return this.route;
    }

    /**
     * Checking for child elements
     * @returns boolean
     */    
    isChildrenExists() :boolean
    {
        return !!this.children;
    }

    /**
     * Getter for child elements
     * @returns boolean
     */       
    getChildren() :MenuWrapper
    {
        return this.children;
    }

    /**
     * Prepare a Class indicating that the menu is active
     * @returns string
     */
    getActivClass():string
    {
        return this.isActiv ? 'active' : '';
    }

    /**
     * Actions associated with activating (clicking) a menu item
     */
    click(): void
    {

        this.children
            ? this.children.invertActivity()
            : this.parent.invertActivity();
        this.activate();
    }
     
}