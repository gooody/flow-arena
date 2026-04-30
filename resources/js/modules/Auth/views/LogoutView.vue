
<script setup lang="ts">
/**
 * ----------------------------------------------------------
 * Imports
 * ----------------------------------------------------------
 */
import { ref, onMounted } from 'vue';
import AuthHttp from '../http/auth.http';
import { useRouter, } from 'vue-router';


/**
 * ----------------------------------------------------------
 * Options
 * ----------------------------------------------------------
 */
defineOptions({
  name: 'LogoutView'
})


/**
 * ----------------------------------------------------------
 * Composables
 * ----------------------------------------------------------
 */
let router = useRouter();


/**
 * ----------------------------------------------------------
 * Methods
 * ----------------------------------------------------------
 */
const onVueMounted = async () => {
    await new AuthHttp().logout();
    window.location.href = '/';
}

/**
 * ----------------------------------------------------------
 * Lifecycle
 * ----------------------------------------------------------
 */
onMounted(onVueMounted)

</script>
<template>
    <div></div>
</template>
<style lang="scss">

</style>
