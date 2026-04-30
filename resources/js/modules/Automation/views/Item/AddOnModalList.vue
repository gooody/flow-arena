<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import { useAddOn } from '@/shared/composables/add-on/useAddOn';
import { AutomationAddOnModalListUseCase } from '../../use-case/automation.add-on-modal-list.use-case';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'AddOnModalList'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
 interface Props {
   btnTitle: string,
   icon?: string,
   useBlockTypes?: string[],
   exceptBlockTypes?:string[],
 }
 
 const props = withDefaults(defineProps<Props>(), {
   icon: 'plus',
   btnTitle: 'Add',
   useBlockTypes: () => [],
   exceptBlockTypes:() => [],
 })
 
const emit = defineEmits<{
   (e: 'selected', value: any): void
}>()

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */

const addOn = useAddOn()
const { addonList } = AutomationAddOnModalListUseCase();


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const selectedAddon = ref();
let items = ref([ ]);

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const selected = (item) => {
    emit('selected', item);
    selectedAddon.value = item;
}

const loadAddons = async () => {
    items.value = await addonList();
}

const onVueMounted = async () => {
    await loadAddons();
}

const getImage = (item) => {
    return addOn.getAddOnCollage( item.alias ) 
}

const getItemsByBlockTypes = () => {

    let useBlockTypesLength = props.useBlockTypes.length;
    let exceptBlockTypesLength = props.exceptBlockTypes.length;
    
    return items.value.filter( 
        item => {
            if (!useBlockTypesLength) {
                return true;
            }
            return props.useBlockTypes.includes(item.blockType)
        }
    ).filter( 
        item => {
            if (!exceptBlockTypesLength) {
                return true;
            }
            return !props.exceptBlockTypes.includes(item.blockType)
        }
    )
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>


<template>
    <b-col v-for="item in getItemsByBlockTypes()" md="3" class="mb-1 py-4 px-2">
        <BCard
            no-body
            :img-src="getImage(item)"
            :img-alt="item.title"
            img-top
            :class="{selected:(selectedAddon?.id === item.id)  }"
            class="item-card"
        >
            <template #header>
                <h4 class="mb-0">
                    {{item.title}}
                </h4>
            </template>
            <BCardFooter class="d-grid gap-2">
                <b-button @click="selected(item)" variant="outline-info" :title="btnTitle" size="sm">
                    <fa :icon="icon" /> 
                    {{btnTitle}}
                </b-button>
            </BCardFooter>
        </BCard> 
    </b-col>
</template>
<style lang="scss">

.selected.item-card {
    background-color: #FFFFFF25;
}

</style>
