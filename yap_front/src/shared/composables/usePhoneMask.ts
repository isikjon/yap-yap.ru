import { ref, watch } from 'vue'

export const usePhoneMask = (initialValue = '') => {
  const phone = ref(initialValue)
  const formattedPhone = ref(formatPhone(initialValue))

  function formatPhone(value: string): string {
    const numbers = value.replace(/\D/g, '')
    
    let cleanNumbers = numbers
    if (cleanNumbers.startsWith('8')) {
      cleanNumbers = '7' + cleanNumbers.slice(1)
    }
    
    if (!cleanNumbers.startsWith('7')) {
      cleanNumbers = '7' + cleanNumbers
    }
    
    cleanNumbers = cleanNumbers.slice(0, 11)
    
    if (cleanNumbers.length === 0) return ''
    if (cleanNumbers.length === 1) return '+7'
    if (cleanNumbers.length <= 4) return `+7 (${cleanNumbers.slice(1)}`
    if (cleanNumbers.length <= 7) return `+7 (${cleanNumbers.slice(1, 4)}) ${cleanNumbers.slice(4)}`
    if (cleanNumbers.length <= 9) return `+7 (${cleanNumbers.slice(1, 4)}) ${cleanNumbers.slice(4, 7)}-${cleanNumbers.slice(7)}`
    
    return `+7 (${cleanNumbers.slice(1, 4)}) ${cleanNumbers.slice(4, 7)}-${cleanNumbers.slice(7, 9)}-${cleanNumbers.slice(9, 11)}`
  }

  function getCleanPhone(): string {
    const clean = formattedPhone.value.replace(/\D/g, '')
    console.log('getCleanPhone:', {
      original: formattedPhone.value,
      clean: clean
    });
    return clean
  }

  function isValidPhone(): boolean {
    const clean = getCleanPhone()
    
    if (clean.length < 10) {
      console.log('Phone validation: too short', {
        formattedPhone: formattedPhone.value,
        cleanPhone: clean,
        length: clean.length
      });
      return false
    }
    
    const isValid = (clean.length === 11 && clean.startsWith('7')) || 
                   (clean.length === 10)
    
    console.log('Phone validation:', {
      formattedPhone: formattedPhone.value,
      cleanPhone: clean,
      length: clean.length,
      startsWithSeven: clean.startsWith('7'),
      isValid: isValid
    });
    
    return isValid
  }

  function handleInput(event: Event) {
    const target = event.target as HTMLInputElement
    const value = target.value
    
    const formatted = formatPhone(value)
    phone.value = value
    formattedPhone.value = formatted
    
    target.value = formatted
  }

  watch(phone, (newValue) => {
    formattedPhone.value = formatPhone(newValue)
  })

  return {
    phone,
    formattedPhone,
    handleInput,
    getCleanPhone,
    isValidPhone,
    formatPhone
  }
} 