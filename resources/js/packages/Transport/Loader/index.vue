<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, watch, onMounted, nextTick } from 'vue';
import { useStore, } from 'vuex';
import {API_LOADER_GETTER_IS_LOADING, API_LOADER_GETTER_LOADER_LOCAL} from "../store/Constants";
import {defineAsyncComponent} from "vue";

const LoaderVariants = {
    // default: ()=> import('./variants/Cube.vue'),
    default: ()=> import('./variants/DefaultLoader.vue'),
};


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'Loader'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
    actions:string|string[],
    variant?: string,
    forcibly?: boolean,
    ignore?: boolean,
    globaly?: boolean,
}

const props = withDefaults(defineProps<Props>(), {
    variant: 'default',
    forcibly: false,
    ignore: false,
    globaly: false,
})

const emit = defineEmits<{
  (e: 'change', value: boolean): void
}>()


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */

const store = useStore();


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const isLoadingRunnedBool = ref(false)


/**
 * ----------------------------------------------------------
 * Computed
 * ----------------------------------------------------------
 */
const isLoading = computed(() => store.getters[API_LOADER_GETTER_IS_LOADING]);

const loadingLocal = computed(() => store.getters[API_LOADER_GETTER_LOADER_LOCAL]);

const local = computed(() => {
    let res = [];
    if (props.actions) {
        res = (Array.isArray(props.actions)?props.actions:props.actions.split(';'));
    }
    return res;
});


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const created = () => {
    if (props.forcibly) {
        isLoadingRunned();
    }
};

const variantComponent = () => {
    return defineAsyncComponent( LoaderVariants[props.variant] );
};
const isLoadingRunned = () => {
    let _loading = false;
    if (props.ignore) {
        isLoadingRunnedBool.value = false;
        return false;
    }

    if (props.forcibly) {
        _loading = true;
    } else {
        for (let route of local.value) {
            if (loadingLocal.value[route]) {
                _loading = true;
                break;
            }
        }
    }
    if (isLoadingRunnedBool.value !== _loading) {
        nextTick(()=>{
            isLoadingRunnedBool.value = _loading;
            emit('change',_loading);
        });
    }
    return true;
}

/**
 * ----------------------------------------------------------
 * Watches
 * ----------------------------------------------------------
 */

watch(() => isLoading, (newVal) => {
    isLoadingRunned();

}, { deep: true })




/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
created();

</script>


<template>
    <div :class="{global:globaly && isLoadingRunnedBool }" class='loader'>
        <b-overlay :show="isLoadingRunnedBool" rounded="sm" variant="transparent" class='loader-overlay'>
            <div v-if="globaly && !ignore ? !isLoadingRunnedBool : true">
                <slot />
            </div>
            <template #overlay>
                <component :is="variantComponent()" />
            </template>
        </b-overlay>
    </div>
</template>

<style scoped lang="scss">
.loader-overlay {
    background-color: #2B2B2B !important;
}
</style>
