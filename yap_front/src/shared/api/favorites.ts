import { apiClient } from './axiosConfig';
import type {
  BookmarkResponse,
  GetBookmarksResponse
} from '../types/favorites';

export const addBookmark = async (sessionToken: string, productId: number | string): Promise<BookmarkResponse> => {
  try {
    const response = await apiClient.post<BookmarkResponse>('/?action=add_bookmark', {
      session_token: sessionToken,
      product_id: productId
    });

    return response.data;
  } catch (error) {
    return {
      success: false,
      error: 'Ошибка сети при добавлении в избранное'
    };
  }
};

export const removeBookmark = async (sessionToken: string, productId: number | string): Promise<BookmarkResponse> => {
  try {
    const response = await apiClient.post<BookmarkResponse>('/?action=remove_bookmark', {
      session_token: sessionToken,
      product_id: productId
    });

    return response.data;
  } catch (error) {
    return {
      success: false,
      error: 'Ошибка сети при удалении из избранного'
    };
  }
};

export const getBookmarks = async (sessionToken: string, withDetails: boolean = false): Promise<GetBookmarksResponse> => {
  try {
    const response = await apiClient.get<GetBookmarksResponse>('/', {
      params: {
        action: 'get_bookmarks',
        session_token: sessionToken,
        with_details: withDetails
      }
    });

    return response.data;
  } catch (error) {
    return {
      success: false,
      error: 'Ошибка сети при загрузке избранного',
      bookmarks: []
    };
  }
}; 