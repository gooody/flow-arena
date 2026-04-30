<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, } from 'vue';
import moment from 'moment';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'Moment'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  date?: Date,
  dateU?: number|string,
  format:string,
}
const props = defineProps<Props>();


/**
 * ----------------------------------------------------------
 * Computed
 * ----------------------------------------------------------
 */
const dateText = computed(() => {
    let date:moment.Moment;

    if (props.date) {
        date = moment(props.date);
    } 
    else if (props.dateU) {
        date = moment.unix( parseInt( `${props.dateU}` ) );
    } 
    else {
        date = moment();
    }

    return date.format(props.format)
});

</script>
<template>
    <span>
        {{ dateText }}
    </span>
</template>
<style lang="scss">

</style>
