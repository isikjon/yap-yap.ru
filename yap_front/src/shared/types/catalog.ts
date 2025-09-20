export interface ICatalogItem {
  id: number | string;
  name: string;
  alias: string;
  url: string;
  image: string;
  count: number;
  published: boolean;
  order: number;
  title_tag: string;
  description_tag: string;
  level: number;
  parent_id: number;
  has_subcategories: boolean;
  subcategories: ICatalogItem[];
  subcategories_count?: number;
  type?: string;
  ucats_type?: string;
}

export interface IUcatsSubcategory {
  id: string;
  name: string;
  alias: string;
  url: string;
  count: number;
  published: boolean;
  image: string;
}

export interface IUcatsCatalogItem {
  id: string;
  name: string;
  alias: string;
  url: string;
  image: string;
  count: number;
  subcategories_count: number;
  published: boolean;
  order: number;
  title_tag: string;
  description_tag: string;
  level: number;
  parent_id: number;
  has_subcategories: boolean;
  subcategories: IUcatsSubcategory[];
  type: string;
  ucats_type: string;
}

export interface ICatalogResponse {
  success: boolean;
  data: ICatalogItem[];
  total: number;
}

export interface IUcatsCatalogResponse {
  success: boolean;
  data: IUcatsCatalogItem[];
  total: number;
}

export type CatalogResponse = ICatalogResponse | IUcatsCatalogResponse;

export interface IToCatalogMark {
  id: string;
  name: string;
  alias: string;
  url: string;
  level: number;
  parent_id: string;
  has_subcategories: boolean;
  subcategories_count: number;
  published: boolean;
  type: string;
  to_mark_id: string;
  count: number;
  image: string;
  models?: IToCatalogModel[];
}

export interface IToCatalogModel {
  id: string;
  name: string;
  alias: string;
  url: string;
  level: number;
  parent_id: string;
  has_subcategories: boolean;
  subcategories_count: number;
  published: boolean;
  type: string;
  to_model_id: string;
  count: number;
  image: string;
  model_types?: IToCatalogModelType[];
}

export interface IToCatalogModelType {
  id: string;
  name: string;
  display_name: string;
  alias: string;
  url: string;
  level: number;
  parent_id: string;
  has_subcategories: boolean;
  subcategories_count: number;
  published: boolean;
  type: string;
  to_type_id: string;
  count: number;
  image: string;
  engine?: string;
  engine_model?: string;
  engine_horse?: string;
  type_year?: string;
}

export interface IToCatalogResponse {
  success: boolean;
  data: IToCatalogMark[];
  total_marks: number;
  total_models?: number;
  total_types?: number;
  filters?: Record<string, any>;
  error?: string;
}

export interface IToProduct {
  id: string;
  name: string;
  article: string;
  manufacturer: string;
  price: number;
  price_formatted: string;
  availability: string;
  description: string;
  category: string;
  subcategory: string;
  image_url?: string;
  properties?: Record<string, any>;
  compatibility?: Record<string, any>;
}

export interface IToProductsPagination {
  current_page: number;
  total_pages: number;
  total_items: number;
  limit: number;
  has_next: boolean;
  has_prev: boolean;
}

export interface IToProductsResponse {
  success: boolean;
  data: IToProduct[];
  pagination: IToProductsPagination;
  filters: Record<string, any>;
  total: number;
  catalog_info: {
    mark_id: string;
    model_id: string;
    type_id: string;
    mark_name: string;
    model_name: string;
    type_name: string;
  };
  error?: string;
}

export interface IToCatalogParams {
  mark_id?: string;
  model_id?: string;
  include_models?: boolean;
  include_types?: boolean;
}

export interface IToProductsParams {
  to_mark_id: string;
  to_model_id: string;
  to_type_id: string;
  page?: number;
  limit?: number;
  search?: string;
  article?: string;
  manufacturer?: string;
} 