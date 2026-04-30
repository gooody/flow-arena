import { App, VueElement } from 'vue';
import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router';
import Route from "./Route/Route";

export default class RouteManager
{
    private routes = {};
    
    add(routePath:string, component:VueElement, ) {
        if (this.routes[routePath]) {
            throw `Route path '${routePath}' already exists`;
        }
        return this.routes[routePath] = new Route(routePath, component);
    }


    attachToVue(vue:App)
    {
        const router = createRouter({
            history: createWebHistory(),
            routes:this.buildRoutes(),
        });
        vue.use(router);
    }


    private buildRoutes() {
        const input = this.routes;
        const root = [];

        for (const fullPath in input) {
            const routeComponent:Route = input[fullPath];

            // special case for "/"
            if (fullPath === '/') {
                root.push({
                    path: '/',
                    ...routeComponent.build(),
                });
                continue;
            }

            // segment the path
            const segments = fullPath.replace(/^\//,'').split('/');
            let currentLevel = root;
            for (let index in segments) {
                const segment = segments[index];
                const isLast = parseInt(index) === segments.length - 1;
                const isFirst = !parseInt(index);
                const path = isFirst
                                ? '/' + segment
                                : segment;

                let existing = currentLevel.find(r => r.path === path);
                if (!existing) {
                    existing = {
                        path,
                        children: [],
                    };
                    currentLevel.push(existing);
                }

                if (isLast) {
                    Object.assign(existing, routeComponent.build())
                }
                
                if (!existing.children) {
                    existing.children = [];
                }

                currentLevel = existing.children;
            }


          
            // handling the case with a trailing "/"
            if (fullPath.endsWith('/') && fullPath !== '/') {
                const segments = fullPath.split('/').filter(Boolean);
                let currentLevel = root;

                for (const segment of segments) {
                    const found = currentLevel.find(r => r.path === '/' + segment);
                    if (found) {
                    currentLevel = found.children || [];
                    }
                }

                currentLevel.push({
                    path: '/',
                    ...routeComponent.build(),
                });
            }
            /*  */
        }

        return root;
    }


}