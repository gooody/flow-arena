<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import MenuWrapper from './MenuWrapper';
import { useRouter } from 'vue-router';


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'MenuItems'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  items: MenuWrapper,
  ulClass:string,
  liClass:string,
  titleWrapperClass:string,
}
const props = defineProps<Props>();


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const router = useRouter();


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const menuOnClick = (item) => {
    item.click();
    router.push( item.getRoute() );
}


</script>
<template>
    <ul :class="[ items.getItemLevelClass(), items.getActivClass(), props.ulClass ]">
        <li v-for="item in items.getItems()" :class="[ item.getActivClass(), props.liClass  ]">
            
            <a @click="menuOnClick(item)" >
                <div :class="props.titleWrapperClass" >
                    <fa v-if="item.isIcon()" :icon="item.getIcon()" />
                    {{ item.getTitle() }}
                </div>
            </a>
            <MenuItems 
                v-if="item.isChildrenExists()" 
                :items=item.getChildren() 
                :ulClass="props.ulClass"
                :liClass="props.liClass"
                :titleWrapperClass="props.titleWrapperClass"
            />
        </li>
    </ul>
</template>
<style lang="scss">
</style>

