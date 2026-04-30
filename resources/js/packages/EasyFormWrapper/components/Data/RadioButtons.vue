<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, watch } from 'vue';
import {  FieldRadioButtonsInterface  } from '../../types';

/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
    name: 'RadioButtons'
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
    attr?: object,
    field: FieldRadioButtonsInterface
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
 * Computed
 * ----------------------------------------------------------
 */
const options = computed(() => {
    let results = [];
    for (let key in props.field.options) {
        results.push( {text: props.field.options[key].text, value: key, disabled: props.field.options[key].disabled,},)
    }
    return results;
});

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
    <BFormRadioGroup
        v-model="value"
        :options="options"
        :id="`${fieldName}`"
        @update:modelValue="updateModelValue"
        @change="change($event, value)"
        v-bind="attr"
        :name="`${fieldName}`"
        buttons
    />
</template>
<style lang="scss">
</style>
