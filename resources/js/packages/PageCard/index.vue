<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { useSlots } from 'vue';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'PageCard'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
    title?: string,
    colLg?: number,
    imgSrc?: string,
    imgAlt?: string,
    style?: string,
};

const props = defineProps<Props>();

/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const slots = useSlots();


</script>
<template>
    <div :class="colLg?`col-lg-${colLg}`:''">
        <BCard 
            class="ide-card"
            :img-src="imgSrc"
            :img-alt="imgAlt"
            :img-top="!!imgSrc"
            :style="style"
        >
            <template v-if="title" #header>
                <div class="ide-card-title">
                    <h4 class="m-0">{{title}}</h4>
                </div>
                <div class="ide-card-actions">
                    <slot name="CardHeaderButtons" />
                </div>
            </template>
            <template v-if="slots.footer" #footer>
                <slot name="footer" />
            </template>
            <BCardText>
                <slot name="card-body" />
            </BCardText>
        </BCard>
    </div>
</template>
