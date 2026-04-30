import { ref, markRaw, shallowRef } from 'vue';
import { useAddOn } from '@/shared/composables/add-on/useAddOn';
import { unflatten } from '@/shared/helpers/ArrAndObj';

export function AutomationAddOnOptionsModalUseCase() 
{
    const OPTION_FIELD_SEPARATOR = '.';

    let isAddOnDeletable = ref(false);
    let automationData = null;
    let addOnComponent = null; 
    let addOnsUse = useAddOn();
    const isModalOpened = ref(false)
    const addOnOptionsFormComponent = shallowRef(null)

    function init(event, automation) {
        addOnComponent = event;
        automationData = automation;
        addOnOptionsFormComponent.value = addOnsUse.getAddOnOptionsForm( addOnComponent.getAddOnData().alias  );
        isModalOpened.value = true;
        isAddOnDeletable.value = addOnComponent.isDeletable();
    }
    
    function deInit() {
        addOnComponent = null;
        isAddOnDeletable.value = false;
        automationData = null;
        addOnOptionsFormComponent.value = null;
        isModalOpened.value = false;
    }


    function getAutomation() {
        return automationData
    }

    function getAddOnId() {
        return addOnComponent.getAddOnData().id;
    }

    function joinOptionKey(key :string[]){
        return key.join(OPTION_FIELD_SEPARATOR);
    }

    function getOptions(reactiveForm) {
        const options = addOnComponent.getAddOnOptions()
        return unflatten(options, OPTION_FIELD_SEPARATOR, reactiveForm)
    }


    // додавання key від expansionPoint до об`єкту
    // видалення key, яких немає в expansionPoint
    function mergeOptionsWithPointBlockByKey(
            obj :object, 
            defaultValue :any, 
            invalidKeyRemover :CallableFunction,
            keyInspector :CallableFunction|null = null 
    ) {
        keyInspector = keyInspector || function(key:string) { return true; };
        let inspectieredKeys = {}

        for (let expansionPoint of addOnComponent.getChildrenExpansionPoints()) {
            const key = expansionPoint.getKey();
            inspectieredKeys[key] = true;

            if (obj[key] || !keyInspector(key)) {
                continue;
            }
            obj[key] = defaultValue;
        }

        for (let key in obj) {
            if (inspectieredKeys[key]) {
                continue;
            }
            invalidKeyRemover(key);
        }
    }

    function updateOption(key :string[], value :string|number) {
        addOnComponent.updateAddOnOption( joinOptionKey(key), value );
    }
    function deleteOption(key :string[]) {
         addOnComponent.deleteAddOnOption( joinOptionKey(key) );
    }

    function getAddOnData() {
        return addOnComponent.getAddOnData();
    }

    function createExpansionPoint( key:string, label:string ){
        return addOnComponent.createExpansionPoint(key, label);
    }

    function updateExpansionPoint( key:string, label:string ){
        return addOnComponent.updateExpansionPoint(key, label)
    }

    function deleteExpansionPoint( key:string ){
        return addOnComponent.deleteExpansionPoint(key);
    }

    function isExpansionPointDeletable( key:string ){
        return addOnComponent.isExpansionPointDeletable(key);
    }

    function deleteAddOn( ){
        addOnComponent.delete();
        deInit();
    }

    return {
        init,
        deInit,
        getAddOnId,
        isAddOnDeletable,
        deleteAddOn,
        isModalOpened,
        addOnOptionsFormComponent,
        addOnUses: {
            getAutomation,
            getOptions,
            mergeOptionsWithPointBlockByKey,
            updateOption,
            getAddOnData,
            deleteOption,
            createExpansionPoint,
            updateExpansionPoint,
            deleteExpansionPoint,
            isExpansionPointDeletable,
        }
    }
}

