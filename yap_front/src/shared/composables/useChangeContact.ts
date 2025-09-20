import { ref } from 'vue';
import { changeContact as changeContactApi, confirmContact as confirmContactApi } from '../api';
import type { 
  IChangeContactRequest,
  IChangeContactResponse,
  IConfirmContactRequest,
  IConfirmContactResponse
} from '../types';

export const useChangeContact = () => {
  const loading = ref(false);
  const error = ref<string | null>(null);
  const changeData = ref<IChangeContactResponse | null>(null);
  const confirmData = ref<IConfirmContactResponse | null>(null);

  const AUTH_TOKEN_KEY = 'auth_token';

  const changeContact = async (
    type: 'email' | 'phone', 
    newContact: string
  ): Promise<IChangeContactResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const sessionToken = localStorage.getItem(AUTH_TOKEN_KEY);
      
      const request: IChangeContactRequest = {
        type,
        new_contact: newContact
      };
      
      if (sessionToken) {
        request.session_token = sessionToken;
      }

      const response = await changeContactApi(request);
      
      if (response.success) {
        changeData.value = response;
        return response;
      } else {
        error.value = response.message || 'Ошибка при запросе смены контакта';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при запросе смены контакта';
      console.error('Error changing contact:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const confirmContact = async (
    type: 'email' | 'phone', 
    code: string
  ): Promise<IConfirmContactResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const sessionToken = localStorage.getItem(AUTH_TOKEN_KEY);
      
      const request: IConfirmContactRequest = {
        type,
        code
      };
      
      if (sessionToken) {
        request.session_token = sessionToken;
      }

      const response = await confirmContactApi(request);
      
      if (response.success) {
        confirmData.value = response;
        
        const USER_PROFILE_KEY = 'user_profile';
        const profileData = localStorage.getItem(USER_PROFILE_KEY);
        if (profileData && response.new_contact) {
          try {
            const profile = JSON.parse(profileData);
            if (type === 'email') {
              profile.email = response.new_contact;
              profile.email_confirmed = 1;
            } else if (type === 'phone') {
              profile.phone = response.new_contact;
              profile.phone_confirmed = 1;
            }
            localStorage.setItem(USER_PROFILE_KEY, JSON.stringify(profile));
            
            response.updated_profile = profile;
          } catch (e) {
            console.error('Error updating profile in localStorage:', e);
          }
        }
        
        return response;
      } else {
        error.value = response.message || 'Ошибка при подтверждении контакта';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при подтверждении контакта';
      console.error('Error confirming contact:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const clearError = () => {
    error.value = null;
  };

  const clearData = () => {
    changeData.value = null;
    confirmData.value = null;
    error.value = null;
  };

  return {
    loading,
    error,
    changeData,
    confirmData,
    changeContact,
    confirmContact,
    clearError,
    clearData
  };
}; 