
import { ref } from 'vue';
import { useRoute, } from 'vue-router';
import AutomationHttp from "../http/automation.http";
import { AutomationConstants } from '../constants/automation';
import Workflow from '@/modules/Automation/services/Workflow';
import AddAddOnEvent from '../services/Workflow/events/add-add-on.event';
import AddOnClickEvent from '../services/Workflow/events/add-on-click.event';
import AddOnMovedEvent from '../services/Workflow/events/add-on-moved.event';
import ExpansionPointClickEvent from '../services/Workflow/events/expansion-point-click.event';
import ExpansionPointMovedEvent from '../services/Workflow/events/expansion-point-moved.event';
import AddOnExpansionPointCreate from '../services/Workflow/events/add-on-expansion-point-create.event';
import AddOnOptionUpdateEvent from '../services/Workflow/events/add-on-option-update.event';
import AddOnOptionDeleteEvent from '../services/Workflow/events/add-on-option-delete.event';
import ExpansionPointUpdateEvent from '../services/Workflow/events/expansion-point-update.event';
import ExpansionPointDeleteEvent from '../services/Workflow/events/expansion-point-delete.event';
import AddOnDeletedEvent from '../services/Workflow/events/add-on-deleted.event';


export function AutomationUseCase() 
{
    const AddOnOptionsModalConst = 'AddOnOptionsModal';
    const AddNewAddOnModalConst = 'AddNewAddOnModal';

    let route = useRoute();
    const id = parseInt(`${route.params.id}`);
    let workflow: Workflow;

    const automationData = ref(null);


    async function saveAutomationSettings(newData) {
        await new AutomationHttp().update(id, {
                title: newData.title,
                status: newData.status,
            });

        automationData.value.title = newData.title;
        automationData.value.status = newData.status;
    }


    async function onAddAddOn(event :AddAddOnEvent) {

        const result = await new AutomationHttp()
            .addAddon(id, event.getNewAddonData());
        
        event.runCallBack(result)
    }
    

    async function onClickAddOn(event :AddOnClickEvent) {
        if (registeredModals[AddOnOptionsModalConst]) {
            registeredModals[AddOnOptionsModalConst].open(event.getComponent(), automationData.value)
        }
    }
    async function onClickExpansionPoint(event :ExpansionPointClickEvent) {
        // open modal "add new AddOn" 
        if (registeredModals[AddNewAddOnModalConst]) {
            registeredModals[AddNewAddOnModalConst].open(event.getComponent())
        }
    }
    async function onMovedAddOn(event :AddOnMovedEvent) {
        const data = event.getComponent();
        await new AutomationHttp().changeAddonPosition(id, { id:data.getId(), data:data.getCoordinates(), })
    }
    async function onMovedExpansionPoint(event :ExpansionPointMovedEvent) {
        const data = event.getComponent();
        await new AutomationHttp().changeExpansionPointPosition(id, { id:data.getId(), data:data.getCoordinates(), })
    }
    async function onUpdateOptionAddOn(event: AddOnOptionUpdateEvent) {
        await new AutomationHttp().changeAddonFormField(
            id, 
            event.getComponent().getId(), 
            { option: event.getOption(), value: event.getValue()   }
        );
    }
    async function onDeleteOptionAddOn(event: AddOnOptionDeleteEvent) {
        await new AutomationHttp().deleteAddonFormField(
            id, 
            event.getComponent().getId(), 
            event.getKey()
        );
    }
    async function onCreateExpansionPoint(event :AddOnExpansionPointCreate) {
        const expansionPoints = await new AutomationHttp()
                .createExpansionPoint(
                    id, 
                    event.getComponent().getId(), 
                    event.getExpansionPointData()
                );
        workflow.getExpansionPointManager().add( expansionPoints )
    }
    async function onUpdateExpansionPoint(event: ExpansionPointUpdateEvent) {
        const automation = await new AutomationHttp().updateExpansionPoint(
            id, 
            event.getComponent().getId(), 
            { key: event.getKey(),  label: event.getLabel() }
        )
    }
    async function onDeleteExpansionPoint(event: ExpansionPointDeleteEvent) {
        await new AutomationHttp().deleteExpansionPoint(
            id, 
            event.getComponent().getId(), 
            event.getKey()
        );
    }

    async function onDeletedAddOn(event :AddOnDeletedEvent) {
        await new AutomationHttp().deleteAddOn(id, <number>event.getComponent().getId() )
    }    

    async function initWorkflow( FlowArenaContainerRef :HTMLInputElement ) {
        workflow = new Workflow(FlowArenaContainerRef);        
        workflow.on('add:add-on', onAddAddOn )
                .on('click:add-on', onClickAddOn )
                .on('click:expansion-point', onClickExpansionPoint)
                .on('moved:add-on', onMovedAddOn)
                .on('deleted:add-on', onDeletedAddOn)
                .on('moved:expansion-point', onMovedExpansionPoint)
                .on('create:expansion-point', onCreateExpansionPoint)
                .on('update:option:add-on', onUpdateOptionAddOn)
                .on('delete:option:add-on', onDeleteOptionAddOn)
                .on('update:expansion-point', onUpdateExpansionPoint)
                .on('delete:expansion-point', onDeleteExpansionPoint);

        workflow.getAddOnManager().add( automationData.value.addOns )
        workflow.getExpansionPointManager().add( automationData.value.expansionPoints )
    }

    async function load() {
        automationData.value = await new AutomationHttp().load(id);
    }

    function isNew() {
        return AutomationConstants.newUrlKey === route.params.id;
    }

    function addNewAddon(newAddonId :number, expansionPointComponent) {
        workflow.addNewAddon(newAddonId, expansionPointComponent);
        registeredModals[AddNewAddOnModalConst].close();
    }

    let registeredModals = {};

    function registerModal(alias:string, ref) {
        registeredModals[alias] = ref;
    }

    return {
        saveAutomationSettings,
        load,
        automationData,
        initWorkflow,
        isNew,
        addNewAddon,
        registerModal,
        constants: {
            AddOnOptionsModalConst,
            AddNewAddOnModalConst 
        }
    }
}

