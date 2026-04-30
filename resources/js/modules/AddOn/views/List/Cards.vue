<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, } from 'vue';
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
    id:number
    alias: string
    title: string
    description:string
    status:string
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
    return addOn.getAddOnCollage( item.alias ) 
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

                </template>
                <BCardBody>
                    <span>Status: 
                        <BBadge :variant="'enabled' == item.status?'success':('disabled' == item.status?'warning':'danger')">
                            {{item.status }} 
                        </BBadge>
                    </span>                    
                    <!-- BCardText>
                        {{item.description}}
                    </BCardText -->
                </BCardBody>
                <BCardFooter class="d-grid gap-2">
                    <b-button :to="{ name:'AddOn', params: { id: item.id }, }" variant="outline-info" title="Edit Add-on" size="sm">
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
