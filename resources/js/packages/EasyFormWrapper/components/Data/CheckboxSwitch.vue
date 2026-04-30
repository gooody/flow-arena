<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, watch } from 'vue';
import {  FieldCheckboxSwitchInterface  } from '../../types';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
    name: 'CheckboxSwitch'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
    modelValue?: boolean
    fieldName: string
    fieldId: string
    disabled?: boolean
    text?: string
    attr?: object
    field?: FieldCheckboxSwitchInterface
}

const props = withDefaults(defineProps<Props>(), {
    text: '',
    attr: () => ({}),
})

const emit = defineEmits<{
    (e: 'update:modelValue', value: boolean): void
    (e: 'change', value: boolean): void
}>()


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const value = ref(false)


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
    <BFormCheckbox
        v-model="value"
        :id="fieldId"
        @update:modelValue="updateModelValue"
        @change="change($event, value)"
        v-bind="attr"
        :name="fieldName"
        switch
        :disabled="disabled"
    >{{ text }}</BFormCheckbox>
</template>
<style lang="scss">
</style>
