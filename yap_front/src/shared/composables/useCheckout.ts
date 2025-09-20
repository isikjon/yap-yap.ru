import { ref } from 'vue';
import { validateCheckout, createOrder, getCheckoutSummary } from '../api';
import { useGuestSession } from './useGuestSession';
import { useCookies } from './useCookies';
import { getDeliveryState } from './useDeliveryModes';
import type { 
  IValidateCheckoutRequest, 
  IValidateCheckoutResponse,
  ICreateOrderRequest,
  ICreateOrderResponse,
  ICheckoutSummaryRequest,
  ICheckoutSummaryResponse
} from '../types';

export const useCheckout = () => {
  const loading = ref(false);
  const error = ref<string | null>(null);
  const validationResult = ref<IValidateCheckoutResponse | null>(null);
  const orderResult = ref<ICreateOrderResponse | null>(null);
  const creatingOrder = ref(false);
  const checkoutSummary = ref<ICheckoutSummaryResponse | null>(null);
  const loadingSummary = ref(false);

  const getSessionToken = async (): Promise<string | null> => {
    const AUTH_TOKEN_KEY = 'auth_token';
    const AUTH_EXPIRES_KEY = 'auth_expires';
    const AUTH_STATUS_KEY = 'auth_status';
    
    const isTokenValid = (): boolean => {
      const token = localStorage.getItem(AUTH_TOKEN_KEY);
      const expires = localStorage.getItem(AUTH_EXPIRES_KEY);
      const authStatus = localStorage.getItem(AUTH_STATUS_KEY);
      
      if (!token || !expires || authStatus !== 'authorized') {
        return false;
      }
      
      const expirationTime = parseInt(expires, 10);
      const currentTime = Math.floor(Date.now() / 1000);
      
      return currentTime < expirationTime;
    };

    if (isTokenValid()) {
      return localStorage.getItem(AUTH_TOKEN_KEY);
    } else {
      const { ensureValidSession } = useGuestSession();
      const session = await ensureValidSession();
      return session?.session_token || null;
    }
  };

  const validateCheckoutData = async (
    phone?: string, 
    email?: string,
    usersAgreementAccepted?: boolean
  ): Promise<IValidateCheckoutResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const sessionToken = await getSessionToken();
      
      if (!sessionToken) {
        error.value = 'Не удалось получить токен сессии';
        return null;
      }
      
      const { selectedModeId, selectedOfficeId } = getDeliveryState();

      if (usersAgreementAccepted !== undefined) {
        const { setUsersAgreement } = useCookies();
        setUsersAgreement(usersAgreementAccepted);
      }

      const request: IValidateCheckoutRequest = {
        session_token: sessionToken,
        obtaining_mode: selectedModeId || null,
        office_id: selectedOfficeId || null,
        users_agreement: "yes"
      };

      if (phone?.trim()) {
        request.phone = phone.trim();
      }
      
      if (email?.trim()) {
        request.email = email.trim();
      }

      const response = await validateCheckout(request);

      if (response.success) {
        validationResult.value = response;
        return response;
      } else {
        error.value = 'Ошибка валидации данных заказа';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при валидации заказа';
      console.error('Error validating checkout:', err);
      return null;
    } finally {
      loading.value = false;
    }
  };

  const clearError = () => {
    error.value = null;
  };

  const clearValidationResult = () => {
    validationResult.value = null;
  };

  const createOrderFromCart = async (
    phone: string,
    email?: string,
    comment?: string,
    usersAgreementAccepted: boolean = true
  ): Promise<ICreateOrderResponse | null> => {
    creatingOrder.value = true;
    error.value = null;

    try {
      const sessionToken = await getSessionToken();
      
      if (!sessionToken) {
        error.value = 'Не удалось получить токен сессии';
        return null;
      }

      const { setUsersAgreement } = useCookies();
      const { selectedModeId, selectedOfficeId } = getDeliveryState();
      
      setUsersAgreement(usersAgreementAccepted);

      const request: ICreateOrderRequest = {
        phone: phone.trim(),
        session_token: sessionToken,
        obtaining_mode: selectedModeId || null,
        office_id: selectedOfficeId || null,
        users_agreement: usersAgreementAccepted ? 'yes' : null
      };

      if (email?.trim()) {
        request.email = email.trim();
      }

      if (comment?.trim()) {
        request.comment = comment.trim();
      }

      console.log('Create order request:', request);

      const response = await createOrder(request);

      if (response.success) {
        orderResult.value = response;
        return response;
      } else {
        error.value = response.message || 'Ошибка при создании заказа';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при создании заказа';
      console.error('Error creating order:', err);
      return null;
    } finally {
      creatingOrder.value = false;
    }
  };

  const clearOrderResult = () => {
    orderResult.value = null;
  };

  const getCheckoutSummaryData = async (): Promise<ICheckoutSummaryResponse | null> => {
    loadingSummary.value = true;
    error.value = null;

    try {
      const sessionToken = await getSessionToken();
      
      if (!sessionToken) {
        error.value = 'Не удалось получить токен сессии';
        return null;
      }

      const request: ICheckoutSummaryRequest = {
        session_token: sessionToken
      };

      const response = await getCheckoutSummary(request);

      if (response.success) {
        checkoutSummary.value = response;
        return response;
      } else {
        error.value = 'Ошибка при получении информации о заказе';
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при получении информации о заказе';
      console.error('Error getting checkout summary:', err);
      return null;
    } finally {
      loadingSummary.value = false;
    }
  };

  const clearCheckoutSummary = () => {
    checkoutSummary.value = null;
  };

  return {
    loading,
    error,
    validationResult,
    orderResult,
    creatingOrder,
    checkoutSummary,
    loadingSummary,
    validateCheckoutData,
    createOrderFromCart,
    getCheckoutSummaryData,
    clearError,
    clearValidationResult,
    clearOrderResult,
    clearCheckoutSummary
  };
}; 