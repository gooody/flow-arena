import {LoginForm} from '../../types';
import { OkHttpResponseType } from '@/core/Contracts/HttpResponseTypes';

export interface LoginInterface
{
	Body: LoginForm,
	ResponseSchema: OkHttpResponseType,
    Result: OkHttpResponseType,
}