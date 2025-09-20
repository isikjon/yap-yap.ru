export interface IProductSticker {
  value: string;
  color_text: string;
  color_background: string;
}

export interface IProduct {
  id: number | string;
  name: string;
  alias: string;
  url: string;
  image: string;
  price: number;
  price_formatted: string;
  price_crossed_out: number;
  price_crossed_out_formatted: string;
  discount_percent: number;
  exist: number;
  time_to_exe: number;
  article: string;
  manufacturer: string;
  sticker: IProductSticker;
  category_id: number | string;
  category_url: string;
  variants?: boolean;
}

export interface IUcatsProduct extends IProduct {
  id: string;
  category_id: string;
  variants: boolean;
}

export interface IPagination {
  current_page: number;
  total_pages: number;
  total_products: number;
  per_page: number;
  has_next: boolean;
  has_prev: boolean;
  next_page: number | null;
  prev_page: number | null;
}

export interface IProductsResponse {
  success: boolean;
  data: IProduct[];
  pagination: IPagination;
}

export interface IUcatsProductsResponse {
  success: boolean;
  data: IUcatsProduct[];
  pagination: IPagination;
  filters: {
    catalog_type: string;
    group?: string;
    search: string;
    manufacturer: string;
    article: string;
  };
}

export interface IProductImage {
  id: number;
  url: string;
  filename: string;
}

export interface IProductProperty {
  id: number;
  caption: string;
  value: string;
  values_array: string[];
  type_id: number;
  type_name: string;
}

export interface IProductStickerDetailed {
  id: number;
  value: string;
  color_text: string;
  color_background: string;
  href: string;
  class_css: string;
  description: string;
}

export interface IProductPriceOffer {
  office_id: number;
  storage_id: number;
  storage_record_id: number;
  price: number;
  price_formatted: string;
  price_crossed_out: number;
  price_crossed_out_formatted: string;
  discount_percent: number;
  exist: number;
  time_to_exe: number;
  reserved: number;
  issued: number;
}

export interface IProductCategory {
  id: number;
  name: string;
  url: string;
}

export interface IProductMeta {
  title: string;
  description: string;
  keywords: string;
  robots: string;
}

export interface IProductReviewStats {
  count: number;
  average_rating: number;
}

export interface IProductReviews {
  stats: IProductReviewStats;
  items: any[];
}

export interface IRelatedProduct {
  id: number;
  name: string;
  alias: string;
  url: string;
  image: string;
}

export interface IProductDetailed {
  id: number;
  name: string;
  alias: string;
  url: string;
  description: string;
  article: string;
  manufacturer: string;
  category: IProductCategory;
  meta: IProductMeta;
  images: IProductImage[];
  properties: IProductProperty[];
  stickers: IProductStickerDetailed[];
  price_offers: IProductPriceOffer[];
  related_products: IRelatedProduct[];
  reviews: IProductReviews;
  published: boolean;
}

export interface IProductDetailedResponse {
  success: boolean;
  product: IProductDetailed;
}

export interface IProductsFilters {
  category_id?: number | string;
  search?: string;
  manufacturer?: string;
  article?: string;
  min_price?: number;
  max_price?: number;
  in_stock?: boolean;
  sort?: 'price_asc' | 'price_desc' | 'name_asc' | 'name_desc' | 'random';
}

export interface IProductsParams extends IProductsFilters {
  page?: number;
  limit?: number;
}

export interface IUcatsProductsParams {
  catalog_type: string;   
  group?: string;         
  search?: string;
  manufacturer?: string;
  article?: string;
  page?: number;
  limit?: number;
  sort?: 'price_asc' | 'price_desc' | 'name_asc' | 'name_desc' | 'random';
}

export interface IUniversalProductsParams extends IProductsParams {
  catalog_type?: string; 
  group?: string;
  to_mark_id?: string;
  to_model_id?: string;
  to_type_id?: string;
  action?: string;
}

export interface IUcatsProductProperty {
  id: number;
  caption: string;
  value: string;
  values_array: any[];
  type_id: number;
  type_name: string;
}

export interface IUcatsProductImage {
  id: number;
  url: string;
  filename: string;
}

export interface IUcatsProductCategory {
  id: string;
  name: string;
  url: string;
}

export interface IUcatsProductMeta {
  title: string;
  description: string;
  keywords: string;
  robots: string;
}

export interface IUcatsProductPriceOffer {
  office_id: number;
  storage_id: number;
  storage_record_id: number;
  price: number;
  price_formatted: string;
  price_crossed_out: number;
  price_crossed_out_formatted: string;
  discount_percent: number;
  exist: number;
  time_to_exe: number;
  reserved: number;
  issued: number;
}

export interface IUcatsProductReviews {
  stats: {
    count: number;
    average_rating: number;
  };
  items: any[];
}

export interface IUcatsProductData {
  catalog_type: string;
  endpoint?: string;
  group?: string;
  resolved_group?: string;
  product_index?: number;
}

export interface IUcatsProductDetailed {
  id: string;
  name: string;
  alias: string;
  url: string;
  description: string;
  article: string;
  manufacturer: string;
  category: IUcatsProductCategory;
  meta?: IUcatsProductMeta;
  images: IUcatsProductImage[];
  properties: IUcatsProductProperty[];
  stickers: any[];
  price_offers: IUcatsProductPriceOffer[];
  related_products: any[];
  reviews: IUcatsProductReviews;
  published: boolean;
  source: string;
  ucats_data?: IUcatsProductData;
  catalog_type?: string;
  group?: string;
}

export interface IUcatsProductResponse {
  success: boolean;
  product: IUcatsProductDetailed;
}

export interface IUcatsProductParams {
  id: string;
  catalog_type: string;
  group?: string;
}

export interface IUniversalProductsResponse {
  success: boolean;
  data: (IProduct | IUcatsProduct)[];
  pagination: IPagination;
}

export interface ISearchUcatsProductsRequest {
  article: string;
}

export interface IArticleSearchItem {
  article: string;
  manufacturer: string;
  name: string;
}

export interface IArticleSearchResponse {
  list: IArticleSearchItem[];
}

export interface ISearchUcatsProductsResponse {
  success: boolean;
  data: Array<{
    id: string;
    name: string;
    alias: string;
    url: string;
    description: string;
    article: string;
    manufacturer: string;
    catalog_type: string;
    catalog_name: string;
    category: {
      id: string;
      name: string;
      url: string;
    };
    images: Array<{
      id: number;
      url: string;
      filename: string;
    }>;
    properties: any[];
    price_offers: Array<{
      price: number;
      price_formatted: string;
      exist: number;
      time_to_exe: number;
    }>;
    published: boolean;
    source: string;
  }>;
  pagination: {
    current_page: number;
    total_pages: number;
    total_products: number;
    per_page: number;
    has_next: boolean;
    has_prev: boolean;
    next_page: number | null;
    prev_page: number | null;
  };
  filters: {
    article: string;
    manufacturer: string;
    search_query: string;
    include_local: boolean;
  };
  search_results_by_catalog: any;
  catalogs_searched: string[];
  catalogs_with_results: string[];
}
