
import {
    UI_GETTER_USER_SETTINGS,
} from "../Constants";


export default {
    [UI_GETTER_USER_SETTINGS]: state => (name:string, defaultValue?:string) => state.settings[name] || defaultValue,
}
