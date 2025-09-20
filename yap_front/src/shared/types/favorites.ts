export interface FavoriteProduct {
  id: number | string;
  name: string;
  description: string;
  article: string;
  manufacturer: string;
  price: number;
  exist: number;
  category_id: number;
  image_src: string;
  product_type: string;
}

export interface AddBookmarkRequest {
  session_token: string;
  product_id: number | string;
}

export interface RemoveBookmarkRequest {
  session_token: string;
  product_id: number | string;
}

export interface GetBookmarksRequest {
  session_token: string;
  with_details?: boolean;
}

export interface BookmarkResponse {
  success: boolean;
  message?: string;
  product_id?: number | string;
  total_bookmarks?: number;
  bookmarks?: (number | string)[];
  error?: string;
}

export interface GetBookmarksResponse {
  success: boolean;
  total_bookmarks?: number;
  bookmarks?: (number | string)[];
  products_details?: FavoriteProduct[];
  error?: string;
} 