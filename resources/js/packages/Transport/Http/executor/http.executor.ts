import axios, { AxiosRequestHeaders, AxiosResponse } from 'axios';
import {
    API_LOADER_ACTION_AFTER_LOAD_STATUS,
    API_LOADER_MUTATION_STATUS,
} from '../../store/Constants';
import {prepareUrl} from "../helper/prepare-url.helper";
import { ExecutorInterfaces } from '../contracts/executor.contract';

export default class HttpExecutor implements ExecutorInterfaces
{
    constructor(
        private store,
    ) {
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    }

    async execute({
            route, 
            method, 
            props,
            target,
            propertyName,
            reqSettings
        }, 
        decoratorsEngine
    ) {
        const url:string = prepareUrl(target.$prefix(), route, reqSettings.params);
        const local = `${target.constructor.className}.${propertyName}`;
        let axiosResults:AxiosResponse;
        this.store.commit(API_LOADER_MUTATION_STATUS, { isLoading:true, local });
        let retults;
        
        decoratorsEngine.emit('confirm');

        try {
            axiosResults = await axios({
                method,
                url,
                baseURL: import.meta.env.VITE_API_URL,
                params: reqSettings.query,
                data: reqSettings.body,
                headers: reqSettings.headers as AxiosRequestHeaders || {
                    'Accept':'application/json',
                    'Content-Type':'application/json',
                    'X-Requested-With':'XMLHttpRequest',
                }
            });

            retults = axiosResults?.data;

            decoratorsEngine.emit('success');

        } catch (error:any) {
            this.store.commit(API_LOADER_MUTATION_STATUS, { isLoading:false, local });
            
            if (decoratorsEngine.ifEventExists('error')) {
                return decoratorsEngine.emit('error', error?.response?.data);
            } else {
                throw error?.response?.data;
            }
            
            //if (reqSettings.__errorHandler) {
            //    reqSettings.__errorHandler(error?.response?.data);
            //} else {
            //    throw error?.response?.data;
            //}
        }
        this.store.dispatch(API_LOADER_ACTION_AFTER_LOAD_STATUS, local);


        if (decoratorsEngine.ifEventExists('transform')) {
            return decoratorsEngine.emitOne('transform', retults);
        }

        //if (reqSettings.__resultTransformer) {
        //    return reqSettings.__resultTransformer(retults);
        //}
        return retults;
    }
}
