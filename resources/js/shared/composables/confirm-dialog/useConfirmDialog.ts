import { ref } from 'vue'

const isOpen = ref(false)
const message = ref('')
let resolver: ((value: boolean) => void) | null = null

export function useWarningModal() {
  const run = (msg: string) => {
    message.value = msg
    isOpen.value = true

    return new Promise<boolean>((resolve) => {
      resolver = resolve
    })
  }

  const confirm = () => {
    isOpen.value = false
    resolver?.(true)
  }

  const cancel = () => {
    isOpen.value = false
    throw new Error('The user did not confirm.');
    resolver?.(false)
  }

  return {
    isOpen,
    message,
    run,
    confirm,
    cancel
  }
}