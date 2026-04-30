<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, watch } from 'vue';
import {  FieldRadioInterface  } from '../../types';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
    name: 'Radio'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
    modelValue?: string
    fieldName: string
    text: string
    fieldId: string
    disabled?: boolean
    attr?: object
    field?: FieldRadioInterface
}

const props = withDefaults(defineProps<Props>(), {
    attr: () => ({}),
    text: '',
})

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void
    (e: 'change', value: string): void
}>()


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const value = ref('')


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
    <BFormRadio
        v-for="(option, optionName) in field.options"
        v-model="value"
        :id="`${fieldName}-${optionName}`"
        :value="optionName"
        @update:modelValue="updateModelValue"
        @change="change($event, value)"
        v-bind="attr"
        :name="`${fieldName}-${optionName}`"
        :disabled="option.disabled"
    >{{ option.text }}</BFormRadio>
</template>
<style lang="scss">
</style>
