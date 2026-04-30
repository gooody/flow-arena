
<template>
  <div id="app">
    
    <b-container>

      <EasyForm 
          v-model="form.values" 
          :fields="form.fields" 
          :errors="form.errors" 
          :valid="form.valid"
      />

      <pre>
        {{ form.values }}
      </pre>
      
    </b-container>



  </div>
</template>

<script>

import EasyForm from './EasyForm/index.vue'

export default {
  async mounted(){
    document.body.setAttribute('data-bs-theme', 'darcula-dark')
    document.body.classList.add("darcula-dark");
  },
  components: {
    EasyForm,
  },
  data () {
    return {
      form:{
        fields: {
          fieldCheckbox:    { 
            type: 'checkbox',
            label: 'Label!! Label!! Label!!',
            description: 'Description!!! Description!!! Description!!! Description!!! Description!!! Description!!! Description!!! ',
            labelClass:'mb-1',        
            text:'text!!! text!!! text!!! text!!! text!!! text!!! text!!! ',
            default: false,
          },
          fieldCheckboxSwitch:    { 
            type: 'checkbox-switch',
            text:'!!!text!!! text!!! text!!! text!!! text!!! text!!! text!!! ',
            default: true,
          },
          fieldCheckboxButton:    { 
            type: 'checkbox-button',
            text:'@@@text!!! text!!! text!!! text!!! text!!! text!!! text!!! ',
            attr:{
              "button-variant":"danger"
            }
          },
          fieldFile:    { type: 'file' },
          fieldInputText:    { 
            type: 'input-text',
            label: 'Label!! Label!! Label!!',
            description: 'Description!!! Description!!! Description!!! Description!!! Description!!! Description!!! Description!!! ',
            labelClass:'mb-1',
            validFeedback:'validFeedback!',
            attr:{
              placeholder:"Enter your name"
            },
            default: 'dqwwqdwqdqwdwd!!!',
          },
          fieldInputNumber:    { type: 'input-number' },
          fieldInputEmail:    { type: 'input-email' },
          fieldInputPassword:    { type: 'input-password' },
          fieldInputSearch:    { type: 'input-search' },
          fieldInputUrl:    { type: 'input-url' },
          fieldInputTel:    { type: 'input-tel' },
          fieldInputDate:    { type: 'input-date' },
          fieldInputTime:    { type: 'input-time' },
          fieldInputRange:    { type: 'input-range' },
          fieldInputColor:    { type: 'input-color' },
          fieldInputDatetime:    { type: 'input-datetime' },
          fieldInputMonth:    { type: 'input-month' },
          fieldInputWeek:    { type: 'input-week' },
          fieldRadio:    { 
            type: 'radio',
            options:{
              optionsName0: { text: "Option 0" },
              optionsName1: { text: "Option 1", disabled:true },
              optionsName2: { text: "Option 2" },
            }
          },
          fieldRadioButtons:    { 
              type: 'radio-buttons',
              label: 'Theme:',
              options:{
                dark: { text: "Dark" },
                light: { text: "Light" },
              },
              colAttr: {cols: 5 },
          fieldRating:    { type: 'rating' },
          fieldSelect:    { 
            type: 'select',
            options:[
              {value: null, text: 'Please select an option', disabled: true},
              {value: 'a', text: 'This is First option'},
              {value: 'b', text: 'Selected Option'},
              {value: {C: '3PO'}, text: 'This is an option with object value'},
              {value: 'd', text: 'This one is disabled'},
            ]
          },
          fieldSpinbutton:    { type: 'spinbutton' },
        },
        errors:{},
        valid:{},
        values:{
          fieldCheckbox: '',
          fieldCheckboxSwitch: '',
          fieldCheckboxButton: '',
          fieldFile: '',
          //fieldInputText: '',
          fieldInputNumber: '',
          fieldInputEmail: '',
          fieldInputPassword: '',
          fieldInputSearch: '',
          fieldInputUrl: '',
          fieldInputTel: '',
          fieldInputDate: '',
          fieldInputTime: '',
          fieldInputRange: '',
          fieldInputColor: '',
          fieldInputDatetime: '',
          fieldInputMonth: '',
          fieldInputWeek: '',
          fieldRadio: '',
          fieldRadioButtons: '',
          fieldRating: '',
          fieldSelect: '',
          fieldSpinbutton: '',
        }
      }


    }
  },
//  methods:{
//
//    ...mapActions({
//      loadProfile:PROFILE_ACTION_LOAD
//    })
//  },
//  computed: {
//    name(){
//      return this.$route.name
//    },
//    list() {
//      return this.$route.matched
//    },
//    isAuth () {
//      return this.$route.path.match('auth')
//    }
//  }
}
</script>

<style lang="scss">

</style>
