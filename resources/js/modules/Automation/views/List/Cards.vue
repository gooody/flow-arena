<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import { useAddOn } from '@/shared/composables/add-on/useAddOn';


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'ListTable'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
type Item = {
    id:number,
    title: string
    status:number
    image:string
};

interface Props {
  items: Item[]
}

const props = withDefaults(defineProps<Props>(), {
  items: () => []
});

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */

const addOn = useAddOn()

/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const getImage = (item:Item) => {
    return addOn.getAddOnCollage( item.addOnAlias ) 
}




</script>
<template>
    <b-row>
        <b-col v-for="item in items" md="3" class="mb-1 p-5">
            <BCard
                no-body
                :img-src="getImage(item)"
                :img-alt="item.title"
                img-top
            >
                <template #header>
                    <h4 class="mb-0">
                        {{item.title}}
                    </h4>
                    <span>Status: 
                        <BBadge v-if="0 == item.status" variant="warning">
                            Disabled
                        </BBadge>
                        <BBadge v-if="1 == item.status" variant="info">
                            Dev Mode
                        </BBadge>
                        <BBadge v-if="2 == item.status" variant="success">
                            Enabled
                        </BBadge>
                    </span>
                </template>

                <BCardFooter class="d-grid gap-2">
                    <b-button :to="{ name:'Automation', params: { id: item.id }, }" variant="outline-info" title="Edit Automation" size="sm">
                        <fa icon="pencil-square" /> 
                        More... >>
                    </b-button>
                </BCardFooter>
            </BCard> 
        </b-col>
    </b-row>    
</template>
<style lang="scss">

</style>
