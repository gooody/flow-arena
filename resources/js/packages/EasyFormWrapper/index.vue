<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import { Fragment, defineAsyncComponent } from 'vue';
import {BFormGroup, BInputGroup} from 'bootstrap-vue-next'
import { 
    BFormFieldsInterface,
    BFormValidInterface,
    BFormModelValueInterface,
    BFormErrorsInterface,
 } from './types';

const dataComponents = {
    'checkbox':          defineAsyncComponent(() => import('./components/Data/Checkbox.vue')),
    'checkbox-switch':   defineAsyncComponent(() => import('./components/Data/CheckboxSwitch.vue')),
    'checkbox-button':   defineAsyncComponent(() => import('./components/Data/CheckboxButton.vue')),
    'input-text':        defineAsyncComponent(() => import('./components/Data/InputText.vue')),
    'input-number':      defineAsyncComponent(() => import('./components/Data/InputNumber.vue')),
    'input-email':       defineAsyncComponent(() => import('./components/Data/InputEmail.vue')),
    'input-password':    defineAsyncComponent(() => import('./components/Data/InputPassword.vue')),
    'input-search':      defineAsyncComponent(() => import('./components/Data/InputSearch.vue')),
    'input-url':         defineAsyncComponent(() => import('./components/Data/InputUrl.vue')),
    'input-tel':         defineAsyncComponent(() => import('./components/Data/InputTel.vue')),
    'input-date':        defineAsyncComponent(() => import('./components/Data/InputDate.vue')),
    'input-time':        defineAsyncComponent(() => import('./components/Data/InputTime.vue')),
    'input-range':       defineAsyncComponent(() => import('./components/Data/InputRange.vue')),
    'input-color':       defineAsyncComponent(() => import('./components/Data/InputColor.vue')),
    'input-datetime':    defineAsyncComponent(() => import('./components/Data/InputDatetime.vue')),
    'input-month':       defineAsyncComponent(() => import('./components/Data/InputMonth.vue')),
    'input-week':        defineAsyncComponent(() => import('./components/Data/InputWeek.vue')),
    'radio':             defineAsyncComponent(() => import('./components/Data/Radio.vue')),
    'radio-buttons':     defineAsyncComponent(() => import('./components/Data/RadioButtons.vue')),
    'rating':            defineAsyncComponent(() => import('./components/Data/Rating.vue')),
    'select':            defineAsyncComponent(() => import('./components/Data/Select.vue')),     
    // TODO: 
    //  BFormCheckboxGroup
    //  BFormRadioGroup
    // 'spinbutton':        defineAsyncComponent(() => import('./components/Spinbutton.vue')),
    // 'file':              defineAsyncComponent(() => import('./components/File.vue')),    
};

const actionComponents = {
    'submit':            defineAsyncComponent(() => import('./components/Action/Submit.vue')),     
}


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'EasyFormWrapper'
});


/**
 * ----------------------------------------------------------
 * Props / Emits
 * ----------------------------------------------------------
 */
interface Props {
  modelValue: BFormModelValueInterface,
  fields: BFormFieldsInterface,
  valid?: BFormValidInterface,
  errors?: BFormErrorsInterface|null,
  successMessage?: string|null,
  errorMessage?: string|null,
}

const props = withDefaults(defineProps<Props>(), {
  valid: () => ({}),
  errors: () => ({}),
  successMessage: null,
  errorMessage: null,
})

const emit = defineEmits<{
  (e: 'update:modelValue', value: object): void
  (e: 'submit', value: object): void
  (e: 'update:field', fieldName: string, value: number|string): void
  (e: 'change:field', fieldName: string, value: number|string): void
}>()


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const created = () => {
    updateValues();
};


const updateValues = () => {
    let values = {};
    for (let fieldName in props.fields) {
        values[fieldName] = undefined !== props.modelValue[fieldName] 
            ? props.modelValue[fieldName] 
            : props.fields[fieldName].default
    }
    emit('update:modelValue', values);            
};

const isDataComponent = (field) => {
    return !!dataComponents[field.type];
};

const getDataComponent = (field) => {
    if (dataComponents[field.type]) {
        return dataComponents[field.type]
    }
    console.warn(`Component type "${field.type}" does not exist`)
    return false;
};

const isActionComponent = (field) => {
    return !!actionComponents[field.type];
};

const getActionComponent = (field) => {
    if (actionComponents[field.type]) {
        return actionComponents[field.type]
    }
    console.warn(`Component type "${field.type}" does not exist`)
    return false;
};

const getFieldId = (fieldName) => {
    return `Field_${fieldName}`;
};

const getState = (field, fieldName) => {
    if (props.errors[fieldName]) {
        return false;
    }
    else if (props.valid[fieldName]) {
        return false;
    }
    return null;
};

const updateModelValue = (newValue, fieldName) => {
    props.modelValue[fieldName] = newValue;
    emit('update:modelValue', props.modelValue);
    emit('update:field', fieldName, newValue);
};

const change = (newValue, fieldName) => {
    emit('change:field', fieldName, newValue);
};

const onSubmit = () => {
    emit('submit', props.modelValue);
};

const onReset = () => {
    // TODO!
};

const prepareErrorsMessage = (message:string|string[]) => {
    return Array.isArray(message) 
        ? message.join(' ') 
        : message;
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
created();

</script>
<template>
    <BForm
        @submit.prevent="onSubmit"
        @reset="onReset"
        autocomplete="off"
    >    
        <b-row v-if="successMessage || errorMessage">
            <b-col cols="12" >
                <b-alert v-if="successMessage" variant="success" :model-value="true">
                    {{successMessage}}
                </b-alert>
                <b-alert v-if="errorMessage" variant="danger" :model-value="true">
                    {{errorMessage}}
                </b-alert>
            </b-col>
        </b-row>
        <b-row> 
            <b-col v-for="(field, fieldName) in fields" v-bind="field.colAttr || {cols:12}" >
                <BFormGroup
                    v-if="isDataComponent(field)"
                    :description="field.description"
                    :label="field.label"
                    :label-for="getFieldId(fieldName)"
                    :valid-feedback="valid[fieldName]"
                    :invalid-feedback="prepareErrorsMessage(errors[fieldName])"
                    :state="getState(field, fieldName)"
                    :label-class="field.labelClass"            
                >
                    <component 
                        :is="getDataComponent(field)" 
                        :text="field.text || ''"
                        :disabled="field.disabled"
                        :attr="field.attr || {}"
                        v-model="modelValue[fieldName]" 
                        :fieldName="fieldName"
                        :fieldId="getFieldId(fieldName)"
                        :field="field"
                        @update:modelValue="updateModelValue($event, fieldName)"
                        @change="change($event, fieldName)"
                    />
                </BFormGroup>
                <div :class="field.parentClass">
                    <component 
                        v-if="isActionComponent(field)" 
                        :is="getActionComponent(field)" 
                        :attr="field.attr || {}"
                        :field="field"
                    />
                </div>
            </b-col>
        </b-row>
    </BForm>
</template>
<style lang="scss">

</style>
