// Т-Банк платежи

// Товар в корзине для создания заказа через T-Bank API
export interface ITbankCartItem {
  product_type: number;
  product_id: number;
  price: number;
  count_need: number;
  t2_manufacturer?: string;
  t2_article?: string;
  t2_name?: string;
  t2_exist?: number;
  t2_time_to_exe?: number;
  t2_time_to_exe_guaranteed?: number;
  t2_storage?: string;
  t2_min_order?: number;
  t2_probability?: number;
  t2_markup?: number;
  t2_price_purchase?: number;
  t2_office_id?: number;
  t2_storage_id?: number;
  t2_product_json?: string;
  t2_json_params?: string;
}

// Создание заказа с корзиной для Т-Банк оплаты
export interface ICreateCartOrderRequest {
  customer_name: string;
  customer_phone: string;
  customer_email?: string;
  order_comment?: string;
  delivery_method: 'pickup' | 'delivery' | 'sdek';
  delivery_address?: string;
  sdek_point_id?: string;
  payment_method: 'tbank';
  session_token: string;
  cart_items?: ITbankCartItem[]; // Товары корзины для неавторизованных пользователей
}

export interface ICreateCartOrderResponse {
  success: boolean;
  message: string;
  data?: {
    order_id: number;
    operation_id: number;
    total_amount: number;
    customer_name: string;
    customer_phone: string;
    customer_email?: string;
  };
}

// Инициация платежа через Т-Банк
export interface ITbankPaymentRequest {
  operation_id: number;
  customer_name?: string;
  customer_email?: string;
  customer_phone?: string;
}

export interface ITbankPaymentResponse {
  success: boolean;
  payment_url?: string;
  payment_id?: string;
  operation_id?: number;
  amount?: number;
  message: string;
}

// Функция конвертации товаров корзины из фронтенд формата в T-Bank API формат
export const convertCartItemsForTbank = (items: import('./index').ICartItem[]): ITbankCartItem[] => {
  return items.map(item => ({
    product_type: item.product_type,
    product_id: item.product_id,
    price: item.price,
    count_need: item.count, // count -> count_need
    t2_manufacturer: item.manufacturer,
    t2_article: item.article,
    t2_name: item.name,
    t2_exist: item.exist,
    t2_time_to_exe: item.time_to_exe,
    t2_storage: item.source,
    // Дополнительные поля из docpart_data, если есть
    ...(item.docpart_data && {
      t2_time_to_exe_guaranteed: item.docpart_data.time_to_exe_guaranteed,
      t2_min_order: item.docpart_data.min_order,
      t2_probability: item.docpart_data.probability,
      t2_markup: item.docpart_data.markup,
      t2_price_purchase: typeof item.docpart_data.price_purchase === 'string' 
        ? parseFloat(item.docpart_data.price_purchase) 
        : item.docpart_data.price_purchase,
      t2_office_id: typeof item.docpart_data.office_id === 'string' 
        ? parseInt(item.docpart_data.office_id) 
        : item.docpart_data.office_id,
      t2_storage_id: typeof item.docpart_data.storage_id === 'string' 
        ? parseInt(item.docpart_data.storage_id) 
        : item.docpart_data.storage_id,
      t2_product_json: JSON.stringify(item.docpart_data),
      t2_json_params: item.docpart_data.json_params
    })
  }));
};
