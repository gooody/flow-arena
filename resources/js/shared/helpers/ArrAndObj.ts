


type AnyObject = Record<string, any>;

export function unflatten(input: Record<string, any>, separator :string = '.', result: AnyObject = {}): AnyObject {

    for (const key in input) {
        const value = input[key];
        const parts = key.split(separator);

        let current = result;

        for (let i = 0; i < parts.length; i++) {
            const part = parts[i];

            if (i === parts.length - 1) {
                current[part] = value;
            } else {
                if (
                    typeof current[part] !== 'object' ||
                    current[part] === null
                ) {
                    current[part] = {};
                }
                current = current[part];
            }
        }
    }

    return result;
}



