
export type LoadType = {
    name:string,
    lastName:string,
    email:string,
}

export type SaveType = {
    name:string,
    lastName:string,
    //email:string,
    password?:string,
    password_confirmation?:string,
}
