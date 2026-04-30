
export interface UrlStringParams {
    [key: string]: string
}


export interface QueryParamsInterfaces {
    body?: Object;     // POST data
    query?: Object;    // GET params
    params?: UrlStringParams;    // URL-string params
    headers?: Object;
}






