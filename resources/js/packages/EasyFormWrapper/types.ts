

type OptionsType = {
    [key:string]: { 
        text: string|number, 
        disabled?:boolean 
    }
}
type SelectOptionType = {
    value: any, 
    text: string, 
    disabled?: boolean
};

export interface FieldInterface { 
    type: string,
    label?:string,
    description?:string,
    labelClass?:string,
    parentClass?:string,
    text?:string,
    disabled?:boolean,
    attr?:object,
    colAttr?: object,
    default?:boolean|string|number
};

export interface FieldCheckboxInterface extends FieldInterface { 
    type: 'checkbox',
    default?:boolean
};

export interface FieldCheckboxSwitchInterface extends FieldInterface { 
    type: 'checkbox-switch',
    default?: boolean,
};

export interface FieldCheckboxButtonInterface extends FieldInterface { 
    type: 'checkbox-button',
    default?: boolean,
};
export interface FieldFileInterface extends FieldInterface { 
    type: 'file',
};

export interface FieldInputTextInterface extends FieldInterface { 
    type: 'input-text',
    default: string|number,
};

export interface FieldInputNumberInterface extends FieldInterface { 
    type: 'input-number' 
};
export interface FieldInputEmailInterface extends FieldInterface { 
    type: 'input-email' 
};
export interface FieldInputPasswordInterface extends FieldInterface { 
    type: 'input-password' 
};
export interface FieldInputSearchInterface extends FieldInterface { 
    type: 'input-search' 
};
export interface FieldInputUrlInterface extends FieldInterface { 
    type: 'input-url' 
};
export interface FieldInputTelInterface extends FieldInterface { 
    type: 'input-tel' 
};
export interface FieldInputDateInterface extends FieldInterface { 
    type: 'input-date' 
};
export interface FieldInputTimeInterface extends FieldInterface { 
    type: 'input-time' 
};
export interface FieldInputRangeInterface extends FieldInterface { 
    type: 'input-range' 
};
export interface FieldInputColorInterface extends FieldInterface { 
    type: 'input-color' 
};
export interface FieldInputDatetimeInterface extends FieldInterface { 
    type: 'input-datetime' 
};
export interface FieldInputMonthInterface extends FieldInterface { 
    type: 'input-month' 
};
export interface FieldInputWeekInterface extends FieldInterface { 
    type: 'input-week' 
};

export interface FieldRadioInterface extends FieldInterface {
    type: 'radio',
    options:OptionsType
};
export interface FieldRadioButtonsInterface extends FieldInterface { 
    type: 'radio-buttons',
    options:OptionsType,
};

export interface FieldRatingInterface extends FieldInterface {  
    type: 'rating' 
};

export interface FieldSelectInterface extends FieldInterface { 
    type: 'select',
    options:SelectOptionType[],
};

export interface FieldSpinbuttonInterface extends FieldInterface {  
    type: 'spinbutton' 
};

export interface ActionSubmitInterface extends FieldInterface {  
    type: 'submit' 
    label: string
};


export interface BFormFieldsInterface {  
    [key:string]:   FieldCheckboxInterface
                    | FieldCheckboxSwitchInterface 
                    | FieldCheckboxButtonInterface 
                    | FieldFileInterface 
                    | FieldInputTextInterface 
                    | FieldInputNumberInterface 
                    | FieldInputEmailInterface 
                    | FieldInputPasswordInterface 
                    | FieldInputSearchInterface 
                    | FieldInputUrlInterface 
                    | FieldInputTelInterface 
                    | FieldInputDateInterface 
                    | FieldInputTimeInterface 
                    | FieldInputRangeInterface 
                    | FieldInputColorInterface 
                    | FieldInputDatetimeInterface 
                    | FieldInputMonthInterface 
                    | FieldInputWeekInterface 
                    | FieldRadioInterface 
                    | FieldRadioButtonsInterface 
                    | FieldRatingInterface 
                    | FieldSelectInterface 
                    | FieldSpinbuttonInterface
                    | ActionSubmitInterface
};

export interface BFormValidInterface {  
    [key:string]: string,
}

export interface BFormModelValueInterface {  
    [key:string]: any,
}

export interface BFormErrorsInterface {  
    [key:string]: string,
}



