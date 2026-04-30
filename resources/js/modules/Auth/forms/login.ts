

export const LOGIN_FORM_FIELDS = {
    email: { 
        type: 'input-email',
        label: 'Email:',
        description: 'Enter your Email to log in',
        labelClass:'mt-3',
        attr:{
          placeholder:"Email"
        },
        default: '',
    },
    password:    { 
        type: 'input-password',
        label: 'Password:',
        description: 'Enter your Password to log in',
        labelClass:'mt-3',
        attr:{
          placeholder:"Password"
        },
        default: '',
    },
    remember: { 
        type: 'checkbox-switch',
        label: '',
        colAttr:6,
        labelClass:'mt-3',        
        text:'Remember me',
        default: false,
    },
    submit: { 
        type: 'submit',
        label: 'Submit',
        parentClass:'d-grid mt-3',        
    },
}
