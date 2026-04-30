import { MenuDataType } from './types';
import MenuItem from './MenuItem';

export default class MenuWrapper
{
    /**
     * list of all menu items
     * @type MenuItem
     */
    private items:MenuItem[] = [];

    /**
     * Substitution level number
     * @type number
     */
    private level:number = 0;

    /**
     * Activity status
     * @type boolean
     */
    private isActiv:boolean = false;

    /**
     * Parent menu
     * @type MenuWrapper
     */
    private parentMenu?:MenuWrapper;

    /**
     * Parent menu element
     * @type MenuItem
     */
    private parentItem?:MenuItem;

    /**
     * @param menuData 
     * @param level 
     * @param parentMenu 
     * @param parentItem 
     */
    constructor(
        menuData:MenuDataType[], 
        level:number = 0, 
        parentMenu?:MenuWrapper, 
        parentItem?:MenuItem
    )
    {
        this.level = level;
        this.parentMenu = parentMenu;
        this.parentItem = parentItem;
        this.prepare(menuData);
    }

    /**
     * Input data processing
     * @param menuData 
     */
    private prepare(menuData:MenuDataType[]):void
    {
        for (let menuItem of menuData) {
            this.items.push( new MenuItem(this, menuItem, this.level) );
        }
    }

    /**
     * Access to the highest element of the menu (which has level=0)
     * @returns MenuWrapper
     */
    getTopParentMenu():MenuWrapper
    {
        return this.parentMenu ? this.parentMenu.getTopParentMenu() : this;
    }

    /**
     * Activate all parent items in the menu tree
     */
    activateAllParents() 
    {
        this.isActiv = true;
        if (this.parentMenu) {
            this.parentMenu.activateAllParents();
        }
        if (this.parentItem) {
            this.parentItem.activate();
        }
    }

    /**
     * deactivate all child items in the menu tree
     */
    deactivateAll() 
    {
        this.isActiv = false;
        for (let item of this.items) {
            item.deactivate();
            const children = item.getChildren();
            if (children) {
                children.deactivateAll();
            }            
        }
    }

    /**
     * activate the current menu branch 
     * and 
     * deactivate all other menu branches
     */
    invertActivity():void
    {
        this.getTopParentMenu().deactivateAll();
        this.activateAllParents();
    }

    /**
     * Getter for list of all menu items
     * @returns MenuItem[]
     */
    getItems():MenuItem[]
    {
        return this.items;
    }

    /**
     * Getter for a class name indicating the nesting level 
     * @returns string
     */
    getItemLevelClass():string
    {
        return `level-${this.level}`
    }

    /**
     * Getter for the class indicating menu activity
     * @returns string
     */
    getActivClass():string
    {
        return this.isActiv ? 'active' : '';
    }
}


