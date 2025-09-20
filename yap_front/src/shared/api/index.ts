export * from './catalog';
export * from './products';
export * from './favorites';
export * from './axiosConfig';
export { getCatalog, getStandardCatalog } from './catalog';
export { 
  getProducts, 
  getProduct, 
  getDiscountProducts,
  getUcatsProducts,
  getUniversalProducts
} from './products';

import { apiClient } from './axiosConfig';
import type {
  IGuestSessionResponse, 
  IClientInfo,
  IUcatsPriceResponse,
  IUcatsPriceRequest,
  IAddToCartRequest,
  IAddToCartResponse,
  ICartInfoResponse,
  ISearchUcatsProductsRequest,
  IArticleSearchResponse,
  IObtainingModesResponse,
  ISetObtainingModeRequest,
  ISetObtainingModeResponse,
  IRemoveCartItemRequest,
  IRemoveCartItemResponse,
  IValidateCheckoutRequest,
  IValidateCheckoutResponse,
  ICreateOrderRequest,
  ICreateOrderResponse,
  ICheckoutSummaryRequest,
  ICheckoutSummaryResponse,
  ISendAuthCodeRequest,
  ISendAuthCodeResponse,
  IAuthRequest,
  IAuthResponse,
  IGetProfileRequest,
  IGetProfileResponse,
  ILogoutRequest,
  ILogoutResponse,
  IUpdateProfileRequest,
  IUpdateProfileResponse,
  IChangeContactRequest,
  IChangeContactResponse,
  IConfirmContactRequest,
  IConfirmContactResponse,
  IGetGarageCarsRequest,
  IGetGarageCarsResponse,
  IAddGarageCarRequest,
  IAddGarageCarResponse,
  IUpdateGarageCarRequest,
  IUpdateGarageCarResponse,
  IDeleteGarageCarRequest,
  IDeleteGarageCarResponse,
  IGetToMarksResponse,
  IGetToModelsRequest,
  IGetToModelsResponse,
  IGetToModelTypesRequest,
  IGetToModelTypesResponse,
  IUpdateCarToLinkRequest,
  IUpdateCarToLinkResponse,
  IOrderHistoryRequest,
  IOrderHistoryResponse,
  ITbankPaymentRequest,
  ITbankPaymentResponse,
  ICreateCartOrderRequest,
  ICreateCartOrderResponse
} from '../types';

export const createGuestSession = async (clientInfo?: IClientInfo): Promise<IGuestSessionResponse> => {
  const response = await apiClient.post<IGuestSessionResponse>('/?action=create_guest_session', {
    client_info: clientInfo || {
      user_agent: navigator.userAgent,
      screen_resolution: `${screen.width}x${screen.height}`,
      language: navigator.language
    }
  });
  
  return response.data;
};

export const searchUcatsArticlePrices = async (params: IUcatsPriceRequest): Promise<IUcatsPriceResponse> => {
  const response = await apiClient.get('/', {
    params: {
      action: 'search_article_prices',
      article: params.article,
      manufacturer: params.manufacturer
    }
  });
  
  return response.data;
};

export const addToCart = async (request: IAddToCartRequest): Promise<IAddToCartResponse> => {
  const requestData = {
    ...request.product,
    product_type: request.product.product_type,
    session_token: request.session_token,
    user_id: request.user_id,
    image_url: request.image_url
  };
  console.log(requestData);
  
  const response = await apiClient.post('/?action=add_to_cart', requestData);
  
  return response.data;
};

export const getCartInfo = async (sessionToken: string): Promise<ICartInfoResponse> => {
  const response = await apiClient.post<ICartInfoResponse>('/?action=get_cart_info', {
    session_token: sessionToken
  });
  
  return response.data;
};

export const searchUcatsProducts = async (params: ISearchUcatsProductsRequest): Promise<IArticleSearchResponse> => {
  const timestamp = () => {
    const now = new Date();
    const time = now.toLocaleTimeString('ru-RU', { 
      hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit'
    } as any);
    const ms = now.getMilliseconds().toString().padStart(3, '0');
    return `${time}.${ms}`;
  };

  console.log(`🔍 [${timestamp()}] SEARCH FIX APPLIED - Starting article search for:`, params.article);
  
  const getCSRFToken = (): string => {
    const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (metaToken) {
      console.log(`🔑 [${timestamp()}] CSRF token found in meta:`, metaToken.substring(0, 8) + '...');
      return metaToken;
    }
    
    const array = new Uint8Array(32);
    crypto.getRandomValues(array);
    const token = Array.from(array, byte => byte.toString(16).padStart(2, '0')).join('');
    console.log(`🔑 [${timestamp()}] Generated new CSRF token:`, token.substring(0, 8) + '...');
    return token;
  };

  const requestObject = JSON.stringify({ value: params.article });
  
  console.log(`📡 [${timestamp()}] FIXED v2: Sending GET request to:`, '/content/shop/docpart/ajax_get_article_list.php');
  console.log(`📦 [${timestamp()}] GET params:`, { 
    request_object: requestObject, 
    csrf_guard_key: getCSRFToken(),
    article: params.article 
  });

  try {
    const startTime = performance.now();
    const response = await apiClient.get('/content/shop/docpart/ajax_get_article_list.php', {
      params: {
        request_object: requestObject,
        csrf_guard_key: getCSRFToken()
      }
    });
    const endTime = performance.now();
    const duration = (endTime - startTime).toFixed(2);
    
    console.log(`✅ [${timestamp()}] Search API response received:`, response.status, `(${duration}ms)`);
    console.log(`📋 [${timestamp()}] Response data:`, response.data);
    console.log(`🔍 [${timestamp()}] DETAILED RESPONSE ANALYSIS:`);
    console.log('   - Response type:', typeof response.data);
    console.log('   - Has list property:', !!response.data?.list);
    console.log('   - List length:', response.data?.list?.length);
    console.log('   - Full list content:', response.data?.list);
    console.log('   - Request params sent:', {
      request_object: requestObject,
      csrf_guard_key: 'hidden',
      article: params.article
    });
    
    if (response.data?.list?.length === 3) {
      console.warn(`🚨 [${timestamp()}] BACKEND ISSUE: Always returning 3 items - likely demo/fallback data!`);
      console.warn(`🔧 [${timestamp()}] Check backend processing of search parameters`);
    }
    
    return response.data;
  } catch (error) {
    console.error(`❌ [${timestamp()}] Search API error:`, error);
    console.error('📍 Error details:', {
      url: '/api/content/shop/docpart/ajax_get_article_list.php',
      method: 'GET',
      article: params.article,
      error: error
    });
    throw error;
  }
};

// УДАЛЕНА ПРОБЛЕМНАЯ ФУНКЦИЯ getUcatsProductByArticle
// Она вызывала таймауты и не нужна для прямой навигации по ID товара

export const getObtainingModes = async (): Promise<IObtainingModesResponse> => {
  const response = await apiClient.get('/', {
    params: {
      action: 'get_obtaining_modes'
    }
  });
  
  return response.data;
};

export const setObtainingMode = async (request: ISetObtainingModeRequest): Promise<ISetObtainingModeResponse> => {
  const response = await apiClient.post('/?action=set_obtaining_mode', request);
  
  return response.data;
};

export const removeCartItem = async (request: IRemoveCartItemRequest): Promise<IRemoveCartItemResponse> => {
  const response = await apiClient.post('/?action=remove_cart_item', request);
  return response.data;
};

export const validateCheckout = async (request: IValidateCheckoutRequest): Promise<IValidateCheckoutResponse> => {
  const response = await apiClient.post('/?action=validate_checkout', request);
  return response.data;
};

export const createOrder = async (request: ICreateOrderRequest): Promise<ICreateOrderResponse> => {
  const response = await apiClient.post('/?action=create_order', request);
  return response.data;
};

export const getCheckoutSummary = async (request: ICheckoutSummaryRequest): Promise<ICheckoutSummaryResponse> => {
  const response = await apiClient.post('/?action=get_checkout_summary', request);
  return response.data;
};

// API для Т-Банк платежей
export const createCartOrder = async (request: ICreateCartOrderRequest): Promise<ICreateCartOrderResponse> => {
  const response = await apiClient.post('/api/create_cart_order.php', request);
  return response.data;
};

export const initiateTbankPayment = async (request: ITbankPaymentRequest): Promise<ITbankPaymentResponse> => {
  const response = await apiClient.post('/content/shop/finance/payment_systems/tinkoff/initiate_payment.php', request);
  return response.data;
};

export const sendAuthCode = async (request: ISendAuthCodeRequest): Promise<ISendAuthCodeResponse> => {
  const response = await apiClient.post('/?action=send_auth_code', request);
  return response.data;
};

export const auth = async (request: IAuthRequest): Promise<IAuthResponse> => {
  const response = await apiClient.post('/?action=auth', request);
  return response.data;
};

export const getProfile = async (request?: IGetProfileRequest): Promise<IGetProfileResponse> => {
  const response = await apiClient.post('/?action=get_profile', request || {});
  return response.data;
};

export const logout = async (data: ILogoutRequest): Promise<ILogoutResponse> => {
  try {
    const response = await apiClient.post('/?action=logout', data);
    return response.data;
  } catch (error) {
    console.error('Logout API error:', error);
    throw error;
  }
};

export const updateProfile = async (request: IUpdateProfileRequest): Promise<IUpdateProfileResponse> => {
  const response = await apiClient.post('/?action=update_profile', request);
  return response.data;
};

export const changeContact = async (request: IChangeContactRequest): Promise<IChangeContactResponse> => {
  const response = await apiClient.post('/?action=change_contact', request);
  return response.data;
};

export const confirmContact = async (request: IConfirmContactRequest): Promise<IConfirmContactResponse> => {
  const response = await apiClient.post('/?action=confirm_contact', request);
  return response.data;
};

export const getGarageCars = async (request?: IGetGarageCarsRequest): Promise<IGetGarageCarsResponse> => {
  const response = await apiClient.post('/?action=get_garage_cars', request || {});
  return response.data;
};

export const addGarageCar = async (request: IAddGarageCarRequest): Promise<IAddGarageCarResponse> => {
  const response = await apiClient.post('/?action=add_garage_car', request);
  return response.data;
};

export const updateGarageCar = async (request: IUpdateGarageCarRequest): Promise<IUpdateGarageCarResponse> => {
  const response = await apiClient.post('/?action=update_garage_car', request);
  return response.data;
};

export const deleteGarageCar = async (request: IDeleteGarageCarRequest): Promise<IDeleteGarageCarResponse> => {
  const response = await apiClient.post('/?action=delete_garage_car', request);
  return response.data;
};

export const getToMarks = async (): Promise<IGetToMarksResponse> => {
  const response = await apiClient.get('/?action=get_to_marks');
  return response.data;
};

export const getToModels = async (request: IGetToModelsRequest): Promise<IGetToModelsResponse> => {
  const response = await apiClient.post('/?action=get_to_models', request);
  return response.data;
};

export const getToModelTypes = async (request: IGetToModelTypesRequest): Promise<IGetToModelTypesResponse> => {
  const response = await apiClient.post('/?action=get_to_model_types', request);
  return response.data;
};

export const updateCarToLink = async (request: IUpdateCarToLinkRequest): Promise<IUpdateCarToLinkResponse> => {
  const response = await apiClient.post('/?action=update_car_to_link', request);
  return response.data;
};

export const getOrderHistory = async (request?: IOrderHistoryRequest): Promise<IOrderHistoryResponse> => {
  const response = await apiClient.post('/?action=get_order_history', request || {});
  return response.data;
};

// Экспорт универсального поиска
export { universalSearch } from './search'; 