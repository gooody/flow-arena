<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, computed, watch, onMounted } from 'vue'
import { useStore, } from 'vuex'
//import {
//    UI_GETTER_SETTINGS,
//    UI_ACTION_UPDATE_SETTINGS_ASYNC
//} from "../../../store/Constants";


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'Profile'
});


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
const store = useStore();


/**
 * ----------------------------------------------------------
 * State (refs/reactive)
 * ----------------------------------------------------------
 */
const themeSettingName = 'theme';


/**
 * ----------------------------------------------------------
 * Computed
 * ----------------------------------------------------------
 */
//const themeSelected = computed(() => store.getters[UI_GETTER_SETTINGS](themeSettingName));


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
// TODO: dark/light Themes
//const changeTheme = () => {
//    const value = 'darcula-dark' == themeSelected.value ? 'darcula-light' : 'darcula-dark';
//    store.dispatch(UI_ACTION_UPDATE_SETTINGS_ASYNC, {
//        name: themeSettingName,
//        value,
//    });
//    document.body.setAttribute('data-bs-theme', value)
//    document.body.classList.remove('darcula-light', 'darcula-dark');
//    document.body.classList.add(value);
//}

</script>
<template>
    <div class="d-flex gap-2 align-items-center">
        <BDropdown
            boundary-padding="0"
            no-wrapper
            no-size
        >
            <template #button-content> 
                <BListGroupItem class="d-flex align-items-center">
                    <BAvatar
                        :size="30"
                        rounded-end="md" 
                        variant="info"
                    />
                </BListGroupItem>
            </template>
            <!-- BDropdownItem @click="changeTheme()">
                Theme: 
                <i class="fa-regular fa-moon"></i>
                <i class="fa-regular fa-sun"></i>
            </BDropdownItem -->
            <BDropdownDivider />
            <BDropdownItem :to="{name: 'Profile' }">Profile</BDropdownItem>
            <BDropdownItem :to="{name: 'Logout' }">Logout</BDropdownItem>
        </BDropdown>
    </div>
</template>
<style lang="scss">
.dropdown-toggle  {
    padding: 0;
    border: 0;
    background-color: #FFFFFF00;
    border-color: #FFFFFF00;
    &:hover, &:active, &.show {
        background-color: #FFFFFF00;
        border: 0;
        border-color: #FFFFFF00;
        padding: 0;
    }
    &::after {
        content: none;
    }

}
</style>
