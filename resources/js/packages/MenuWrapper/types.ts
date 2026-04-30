import { RouteLocationRaw } from 'vue-router';

export type MenuDataType = {
        title: string,
        icon: string,
        route?: RouteLocationRaw,
        children?: MenuDataType[],
        aliases?: string[]
}
