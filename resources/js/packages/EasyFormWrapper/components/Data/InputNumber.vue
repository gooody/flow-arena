<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, watch } from 'vue';
import {  FieldInputNumberInterface  } from '../../types';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
    name: 'InputNumber'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
    modelValue?: number
    fieldName: string
    fieldId: string
    disabled?: boolean
    attr?: object
    field?: FieldInputNumberInterface
}

const props = withDefaults(defineProps<Props>(), {
    attr: () => ({}),
})

const emit = defineEmits<{
    (e: 'update:modelValue', value: number): void
    (e: 'change', value: number): void
}>()


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const value = ref(0)


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const created = () => {
    updateValues();
};

const updateModelValue = (newValue) => {
    emit('update:modelValue', newValue);
};

const change = (event, newValue) => {
    emit('change', newValue);
}


const updateValues = () => {
    value.value = props.modelValue;
};

/**
 * ----------------------------------------------------------
 * Watches
 * ----------------------------------------------------------
 */
watch(() => props.modelValue, (newVal) => {
    updateValues();
}, { deep: true })

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
created();

</script>
<template>
    <BFormInput
        v-model="value"
        :id="fieldId"
        @update:modelValue="updateModelValue"
        @change="change($event, value)"
        type="number"
        v-bind="attr"
        :disabled="disabled"
    />
</template>
<style lang="scss">
</style>
