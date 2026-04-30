
export const GROUP_INFORMATION_FORM_FIELDS = {
    active: { 
        type: 'checkbox-switch',
        text:'Enabled',
        default: true,
    },
    title: { 
        type: 'input-text',
        label: 'title:',
        labelClass:'mt-3',
        attr:{
          placeholder:"Title"
        },
        default: '',
    },
}
