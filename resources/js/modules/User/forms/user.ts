

export const USER_INFORMATION_FORM_FIELDS = {
    active: { 
        type: 'checkbox-switch',
        text:'Enabled',
        default: true,
    },
    email: { 
        type: 'input-email',
        label: 'Email:',
        description: 'Enter a Email to log in',
        labelClass:'mt-3',
        attr:{
          placeholder:"Email"
        },
        default: '',
    },
    name: { 
        type: 'input-text',
        label: 'Name:',
        labelClass:'mt-3',
        attr:{
          placeholder:"Name"
        },
        default: '',
        colAttr: {cols: 6 },
    },
    lastName: { 
        type: 'input-text',
        label: 'Last Name:',
        labelClass:'mt-3',
        attr:{
          placeholder:"Last Name"
        },
        default: '',
        colAttr: {cols: 6 },
    },
    password:    { 
        type: 'input-password',
        label: 'Password:',
        description: 'Enter a password to log in',
        labelClass:'mt-3',
        attr:{
          placeholder:"Password"
        },
        default: '',
        colAttr: {cols: 6 },
    },
    password_confirmation:    { 
        type: 'input-password',
        label: 'Confirm password:',
        description: 'Enter a password again.',
        labelClass:'mt-3',
        attr:{
          placeholder:"Password"
        },
        default: '',
        colAttr: {cols: 6 },
    },
}
