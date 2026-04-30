<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, watch } from 'vue';
import {  FieldInputTextInterface  } from '../../types';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
    name: 'InputText'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
    modelValue?: string
    fieldName: string
    fieldId: string
    disabled?: boolean
    attr?: object
    field?: FieldInputTextInterface
}

const props = withDefaults(defineProps<Props>(), {
    attr: () => ({}),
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
    <BFormInput
        v-model="value"
        :id="fieldId"
        @update:modelValue="updateModelValue"
        @change="change($event, value)"
        type="text"
        v-bind="attr"
        :disabled="disabled"
        autocomplete="false"
    />
</template>
<style lang="scss">
</style>
