
export function prepareUrl(prefix:string, route:string, urlParams?:UrlStringParams):string {
    if (urlParams) {
        for(let field in urlParams) {
            route = route.replace(`{${field}}`, urlParams[field]);
        }
    }
    return route ? `/${prefix}/${route}` : `/${prefix}`
}
