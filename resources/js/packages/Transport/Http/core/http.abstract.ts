
import { prepareUrl } from '../helper/prepare-url.helper';

export default abstract class Abstract
{
     abstract $prefix():string;

     protected getUrl(route:string):string {
         const apiUrl = process.env.MIX_API_URL || '';
         return `${apiUrl.replace(/\/$/, '')}/${prepareUrl(this.$prefix(), route).replace(/^\//, '')}`
     }

}
