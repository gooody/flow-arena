
interface RouteRequestInterface<TParams = unknown, TQuery = unknown, TBody = unknown, THeaders = unknown> {
    params?:    TParams;
    query?:     TQuery;
    body?:      TBody;
    headers?:   THeaders;
}

export interface GetRouteRequestInterface<TParams = unknown, TQuery = unknown, TBody = unknown, THeaders = unknown> extends RouteRequestInterface 
{}

export interface PostRouteRequestInterface<TParams = unknown, TQuery = unknown, TBody = unknown, THeaders = unknown> extends RouteRequestInterface 
{}

export interface PutRouteRequestInterface<TParams = unknown, TQuery = unknown, TBody = unknown, THeaders = unknown> extends RouteRequestInterface 
{}

export interface DelRouteRequestInterface<TParams = unknown, TQuery = unknown, TBody = unknown, THeaders = unknown> extends RouteRequestInterface 
{}
