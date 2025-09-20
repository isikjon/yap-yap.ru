export * from './catalog';
export * from './garage';
export * from './icons';
export * from './nav';
export * from './option';
export * from './product';
export * from './favorites';
export * from './tbank';

export type {
  ICar,
  IGetGarageCarsRequest,
  IGetGarageCarsResponse,
  IAddGarageCarRequest,
  IAddGarageCarResponse,
  IUpdateGarageCarRequest,
  IUpdateGarageCarResponse,
  IDeleteGarageCarRequest,
  IDeleteGarageCarResponse,
  ICarFormData,
  ICarSelectOptions
} from "./garage";

export type { 
  IProduct, 
  IProductSticker, 
  IProductsResponse, 
  IPagination,
  ISearchUcatsProductsRequest,
  ISearchUcatsProductsResponse,
  IArticleSearchItem,
  IArticleSearchResponse
} from './product';

export interface IGuestSession {
  session_token: string;
  session_id: number;
  expires: number;
  user_id: number;
}

export interface IGuestSessionResponse {
  success: boolean;
  session_token: string;
  session_id: number;
  expires: number;
  expires_formatted: string;
  user_id: number;
  message: string;
}

export interface IClientInfo {
  user_agent?: string;
  ip?: string;
  screen_resolution?: string;
  language?: string;
}

export interface IUcatsPriceOffer {
  storage_id: number;
  storage_name: string;
  article: string;
  manufacturer: string;
  name: string;
  price: number;
  price_formatted: string;
  exist: number;
  time_to_exe: number;
  storage: string;
  probability: number;
  min_order: number;
}

export interface IUcatsBestPrice {
  price: number;
  price_formatted: string;
  storage_name: string;
  exist: number;
  time_to_exe: number;
  manufacturer: string;
  name: string;
}

export interface IUcatsPriceResponse {
  success: boolean;
  article: string;
  cleaned_article: string;
  manufacturer: string;
  total_offers: number;
  best_price: IUcatsBestPrice;
  price_offers: IUcatsPriceOffer[];
}

export interface IUcatsPriceRequest {
  article: string;
  manufacturer: string;
}

export interface IAddToCartProductUcats {
  product_type: 'ucats';
  article: string;
  manufacturer: string;
  name: string;
  count_need?: number;
  update_if_exists?: boolean;
  update_mode?: 'add' | 'replace';
}

export interface IAddToCartProductCatalog {
  product_type: 'catalog';
  product_id: number;
  count_need: number;
  update_if_exists?: boolean;
  update_mode?: 'add' | 'replace';
}

export interface IAddToCartProductDocpart {
  product_type: 'docpart';
  article: string;
  manufacturer: string;
  name: string;
  price: number;
  exist: number;
  time_to_exe: number;
  storage_id: number;
  office_id: number;
  count_need?: number;
  update_if_exists?: boolean;
  update_mode?: 'add' | 'replace';
  probability?: number;
  time_to_exe_guaranteed?: number;
}

export type IAddToCartProduct = IAddToCartProductUcats | IAddToCartProductCatalog | IAddToCartProductDocpart;

export interface IAddToCartRequest {
  product: IAddToCartProduct;
  session_token?: string;
  user_id?: number;
  image_url?: string;
}

export interface ICartProduct {
  article: string;
  manufacturer: string;
  name: string;
  price: number;
  price_formatted: string;
  count: number;
  exist: number;
  time_to_exe: number;
}

export interface IAddToCartResponse {
  success: boolean;
  message: string;
  action: 'added' | 'updated';
  product: ICartProduct;
  previous_count?: number;
}

export interface ICartDocpartData {
  manufacturer: string;
  article: string;
  article_show: string;
  name: string;
  exist: number;
  price: number;
  time_to_exe: number;
  time_to_exe_guaranteed: number;
  storage: string;
  min_order: number;
  probability: number;
  office_id: string;
  storage_id: string;
  office_caption: string;
  color: string;
  storage_caption: string;
  price_purchase: string;
  markup: number;
  product_type: number;
  product_id: number;
  storage_record_id: number;
  product_url: string | null;
  json_params: string;
  valid: boolean;
  search_name: string | null;
  url: string;
  aid: number;
  count_need: number;
  check_hash: string;
}

export interface ICartItem {
  cart_id: number;
  product_type: number;
  product_id: number;
  name: string;
  manufacturer: string;
  article: string;
  price: number;
  price_formatted: string;
  count: number;
  total_price: number;
  total_price_formatted: string;
  exist: number;
  image?: string;
  time_to_exe: number;
  added_time: number;
  added_time_formatted: string;
  source: 'ucats' | 'catalog' | 'docpart';
  docpart_data?: ICartDocpartData;
  ucats_data?: any;
  catalog_data?: any;
}

export interface ICartSummary {
  total_items: number;
  unique_items: number;
  total_sum: number;
  total_sum_formatted: string;
  ucats_items: number;
  docpart_items: number;
  catalog_items: number;
}

export interface ICartInfoResponse {
  success: boolean;
  cart_total_items: number;
  cart_total_sum: number;
  cart_total_sum_formatted: string;
  items: ICartItem[];
  user_id: string;
  session_info: string;
  items_count: number;
  summary: ICartSummary;
}

export interface IObtainingMode {
  id: number;
  name: string;
  handler: string;
  available: boolean;
}

export interface IOffice {
  id: number;
  name: string;
  city: string;
  address: string;
  phone: string;
  work_hours: string;
  coordinates: {
    latitude: number;
    longitude: number;
  };
}

export interface IObtainingModesResponse {
  success: boolean;
  obtaining_modes: IObtainingMode[];
  offices: IOffice[];
  current_mode?: IObtainingMode;
}

export interface ISetObtainingModeRequest {
  obtaining_mode: number;
  office_id?: number;
  delivery_address?: string;
  session_token?: string;
  additional_params?: Record<string, any>;
}

export interface ISetObtainingModeResponse {
  success: boolean;
  message: string;
  how_get_data?: any;
}

export interface IRemoveCartItemRequest {
  cart_id: number;
  session_token?: string;
}

export interface IRemoveCartItemResponse {
  success: boolean;
  message: string;
  cart_id: number;
  cart_total_items: number;
  cart_total_sum: number;
  cart_total_sum_formatted: string;
}

export interface IValidateCheckoutRequest {
  phone?: string;
  email?: string;
  session_token?: string;
  obtaining_mode?: number | null;
  office_id?: number | null;
  users_agreement?: string | null;
}

export interface IValidationDetails {
  cart_not_empty: boolean;
  obtaining_mode_set: boolean;
  users_agreement_accepted: boolean;
  contacts_valid: boolean;
}

export interface IValidateCheckoutResponse {
  success: boolean;
  is_valid: boolean;
  errors: string[];
  user_authorized: boolean;
  validation_details: IValidationDetails;
}

export interface ICreateOrderRequest {
  phone: string;
  email?: string;
  comment?: string;
  session_token?: string;
  obtaining_mode?: number | null;
  office_id?: number | null;
  users_agreement?: string | null;
}

export interface ICreateOrderResponse {
  success: boolean;
  message: string;
  order_id?: number;
  order_total?: number;
  order_total_formatted?: string;
  items_count?: number;
  order_url?: string;
  created_time?: number;
  created_time_formatted?: string;
}

export interface ICheckoutSummaryItem {
  cart_id: number;
  name: string;
  manufacturer: string;
  article: string;
  price: number;
  count: number;
  total_price: number;
  time_to_exe: string;
  exist: number;
}

export interface ICheckoutSummaryRequest {
  session_token?: string;
}

export interface ICheckoutSummaryObtainingInfo {
  mode: number;
  office_id?: number;
  office_name?: string;
  mode_name: string;
  office_info?: {
    id: number;
    name: string | null;
    city: string;
    address: string;
    phone: string;
    work_hours: string | null;
  };
  delivery_address?: string;
}

export interface ICheckoutSummaryResponse {
  success: boolean;
  items: ICheckoutSummaryItem[];
  total_items: number;
  total_sum: number;
  total_sum_formatted: string;
  obtaining_info: ICheckoutSummaryObtainingInfo;
  user_info?: any;
  user_authorized: boolean;
}

export interface ISendAuthCodeRequest {
  contact?: string;
  email?: string;
  phone?: string;
}

export interface ISessionData {
  session_token: string;
  contact: string;
  contact_type: 'email' | 'phone';
  action_type: 'login' | 'register';
  code_expires: number;
}

export interface ISendAuthCodeResponse {
  success: boolean;
  message: string;
  expires_in: number;
  contact: string;
  contact_type: 'email' | 'phone';
  action_type: 'login' | 'register';
  user_exists: boolean;
  email?: string;
  phone?: string;
  generated_code?: string;
  session_data: ISessionData;
}

export interface IAuthRequest {
  code: string;
  session_data: ISessionData;
  name?: string;
  surname?: string;
}

export interface IUserProfile {
  user_id: number;
  email: string;
  phone?: string;
  name?: string;
  surname?: string;
  patronymic?: string;
  email_confirmed: number;
  phone_confirmed: number;
  time_registered: number;
  time_last_visit: number;
}

export interface IAuthResponse {
  success: boolean;
  action: 'login' | 'register';
  is_new_user: boolean;
  message: string;
  user_profile?: IUserProfile;
  session_token: string;
  csrf_guard_key: string;
  expires: number;
  redirect_url?: string;
}

export interface IGetProfileRequest {
  session_token?: string;
}

export interface IGetProfileResponse {
  success: boolean;
  is_authorized: boolean;
  user_profile: IUserProfile | null;
}

export interface ILogoutRequest {
  session_token?: string;
}

export interface ILogoutResponse {
  success: boolean;
  message: string;
  session_deleted?: boolean;
}

export interface IUpdateProfileRequest {
  session_token?: string;
  name?: string;
  surname?: string;
  patronymic?: string;
}

export interface IUpdateProfileResponse {
  success: boolean;
  message: string;
  user_profile?: IUserProfile;
}

export interface IChangeContactRequest {
  session_token?: string;
  type: 'email' | 'phone';
  new_contact: string;
}

export interface IChangeContactResponse {
  success: boolean;
  message: string;
  type?: 'email' | 'phone';
  new_contact?: string;
  expires_in?: number;
  generated_code?: string;
}

export interface IConfirmContactRequest {
  session_token?: string;
  type: 'email' | 'phone';
  code: string;
}

export interface IConfirmContactResponse {
  success: boolean;
  message: string;
  type?: 'email' | 'phone';
  new_contact?: string;
  updated_profile?: IUserProfile;
}

export interface IOrderHistoryRequest {
  session_token: string;
  page?: number;
  limit?: number;
  order_id?: number;
  status?: number;
  paid?: 0 | 1 | 2;
  time_from?: number;
  time_to?: number;
}

export interface IOrderItem {
  id: number;
  product_type: string;
  product_id: number | null;
  price: number;
  price_formatted: string;
  count_need: number;
  status: number;
  status_name: string;
  status_color: string;
  t2_manufacturer: string;
  t2_article: string;
  t2_name: string;
  t2_exist: number;
  t2_time_to_exe: number;
  item_total: number;
  item_total_formatted: string;
  image_src: string;
}

export interface IOrder {
  id: number;
  time: number;
  time_formatted: string;
  date_formatted: string;
  status: number;
  status_name: string;
  status_color: string;
  paid: 0 | 1 | 2;
  paid_status: string;
  paid_type: number | null;
  paid_type_name: string | null;
  total_sum: number;
  total_sum_formatted: string;
  total_items: number;
  obtain_caption: string;
  office_name: string | null;
  unread_messages: number;
  has_unread_messages: boolean;
  garage_ids: number[];
  how_get_data: any;
  items: IOrderItem[];
}

export interface IOrderHistoryPagination {
  current_page: number;
  total_pages: number;
  total_orders: number;
  limit: number;
  has_next: boolean;
  has_prev: boolean;
}

export interface IOrderHistoryFilters {
  page: number;
  limit: number;
  order_id?: number;
  status?: number;
  paid?: 0 | 1 | 2;
  time_from?: number;
  time_to?: number;
}

export interface IOrderStatus {
  id: number;
  name: string;
  color: string;
}

export interface IOrderHistoryResponse {
  success: boolean;
  orders: IOrder[];
  pagination: IOrderHistoryPagination;
  filters: IOrderHistoryFilters;
  available_statuses: IOrderStatus[];
  user_id: number;
}

// СДЭК типы
export interface ISdekPoint {
  point_id: string;
  point_name: string;
  city: string;
  address: string;
  work_time: string;
  phone: string;
}

export interface ISdekSettings {
  defaultCity: string;
  cityFrom: string;
}

export interface ISdekSettingsResponse {
  success: boolean;
  settings: ISdekSettings;
  error?: string;
  message?: string;
}

// Расширяем существующие типы
declare global {
  interface Window {
    ISDEKWidjet: any;
  }
}