

export const PROFILE_FORM_FIELDS = {
    email: { 
        type: 'input-email',
        label: 'Email:',
        description: 'Enter your Email to log in',
        labelClass:'mt-3',
        attr:{
          placeholder:"Email"
        },
        default: '',
        disabled:true,
        //colAttr: {cols: 7 },
    },
//    theme: { 
//        type: 'radio-buttons',
//        label: 'Theme:',
//        options:{
//          dark: { text: "Dark" },
//          light: { text: "Light" },
//        },
//        colAttr: {cols: 5 },
//        attr:{
//          "button-variant": "outline-primary",
//        }
//    },
    name: { 
        type: 'input-text',
        label: 'Name:',
        //description: 'Enter your Name',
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
        //description: 'Enter your Last Name',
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
        description: 'Enter your Password to log in',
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
        description: 'Enter your password again.',
        labelClass:'mt-3',
        attr:{
          placeholder:"Password"
        },
        default: '',
        colAttr: {cols: 6 },
    },

    submit: { 
        type: 'submit',
        label: 'Save',
        parentClass:'mt-3',        
    },
}
