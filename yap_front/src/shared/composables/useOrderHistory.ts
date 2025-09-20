import { ref, computed } from 'vue';
import { getOrderHistory } from '../api';
import type { 
  IOrderHistoryRequest,
  IOrderHistoryResponse,
  IOrder,
  IOrderHistoryPagination,
  IOrderHistoryFilters,
  IOrderStatus
} from '../types';

export const useOrderHistory = () => {
  const loading = ref(false);
  const error = ref<string | null>(null);
  const orders = ref<IOrder[]>([]);
  const pagination = ref<IOrderHistoryPagination | null>(null);
  const filters = ref<IOrderHistoryFilters | null>(null);
  const availableStatuses = ref<IOrderStatus[]>([]);
  const userId = ref<number | null>(null);

  const AUTH_TOKEN_KEY = 'auth_token';
  const AUTH_EXPIRES_KEY = 'auth_expires';
  const AUTH_STATUS_KEY = 'auth_status';

  const hasOrders = computed(() => orders.value.length > 0);
  const totalOrders = computed(() => pagination.value?.total_orders || 0);
  const currentPage = computed(() => pagination.value?.current_page || 1);
  const totalPages = computed(() => pagination.value?.total_pages || 0);
  const hasNextPage = computed(() => pagination.value?.has_next || false);
  const hasPrevPage = computed(() => pagination.value?.has_prev || false);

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

  const fetchOrderHistory = async (params?: Omit<IOrderHistoryRequest, 'session_token'>): Promise<IOrderHistoryResponse | null> => {
    loading.value = true;
    error.value = null;

    try {
      const token = localStorage.getItem(AUTH_TOKEN_KEY);
      if (!token || !isTokenValid()) {
        error.value = 'Необходима авторизация для получения истории заказов';
        return null;
      }

      const request: IOrderHistoryRequest = {
        session_token: token,
        ...params
      };

      const response = await getOrderHistory(request);
      
      if (response.success) {
        orders.value = response.orders;
        pagination.value = response.pagination;
        filters.value = response.filters;
        availableStatuses.value = response.available_statuses;
        userId.value = response.user_id;
        return response;
      } else {
        error.value = 'Ошибка при получении истории заказов';
        orders.value = [];
        return null;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при получении истории заказов';
      console.error('Error fetching order history:', err);
      orders.value = [];
      return null;
    } finally {
      loading.value = false;
    }
  };

  const loadPage = async (page: number): Promise<void> => {
    await fetchOrderHistory({ 
      ...filters.value,
      page 
    });
  };

  const loadNextPage = async (): Promise<void> => {
    if (hasNextPage.value) {
      await loadPage(currentPage.value + 1);
    }
  };

  const loadPrevPage = async (): Promise<void> => {
    if (hasPrevPage.value) {
      await loadPage(currentPage.value - 1);
    }
  };

  const applyFilters = async (newFilters: Omit<IOrderHistoryRequest, 'session_token'>): Promise<void> => {
    await fetchOrderHistory({ 
      page: 1,
      ...newFilters 
    });
  };

  const searchByOrderId = async (orderId: number): Promise<void> => {
    await fetchOrderHistory({ 
      page: 1,
      order_id: orderId 
    });
  };

  const filterByStatus = async (status: number): Promise<void> => {
    await fetchOrderHistory({ 
      page: 1,
      status 
    });
  };

  const filterByPaidStatus = async (paid: 0 | 1 | 2): Promise<void> => {
    await fetchOrderHistory({ 
      page: 1,
      paid 
    });
  };

  const filterByDateRange = async (timeFrom: number, timeTo: number): Promise<void> => {
    await fetchOrderHistory({ 
      page: 1,
      time_from: timeFrom,
      time_to: timeTo 
    });
  };

  const clearFilters = async (): Promise<void> => {
    await fetchOrderHistory({ page: 1, limit: 20 });
  };

  const refreshOrders = async (): Promise<void> => {
    await fetchOrderHistory(filters.value || { page: 1, limit: 20 });
  };

  const findOrderById = (orderId: number): IOrder | undefined => {
    return orders.value.find(order => order.id === orderId);
  };

  const getOrdersByStatus = (status: number): IOrder[] => {
    return orders.value.filter(order => order.status === status);
  };

  const getUnpaidOrders = (): IOrder[] => {
    return orders.value.filter(order => order.paid === 0);
  };

  const getPaidOrders = (): IOrder[] => {
    return orders.value.filter(order => order.paid === 1);
  };

  const getOrdersWithUnreadMessages = (): IOrder[] => {
    return orders.value.filter(order => order.has_unread_messages);
  };

  const getTotalUnreadMessages = (): number => {
    return orders.value.reduce((total, order) => total + order.unread_messages, 0);
  };

  const getOrderStatusName = (statusId: number): string => {
    const status = availableStatuses.value.find(s => s.id === statusId);
    return status?.name || 'Неизвестный статус';
  };

  const getOrderStatusColor = (statusId: number): string => {
    const status = availableStatuses.value.find(s => s.id === statusId);
    return status?.color || '#gray';
  };

  const clearError = () => {
    error.value = null;
  };

  const clearOrders = () => {
    orders.value = [];
    pagination.value = null;
    filters.value = null;
    availableStatuses.value = [];
    userId.value = null;
    error.value = null;
  };

  return {
    loading,
    error,
    orders,
    pagination,
    filters,
    availableStatuses,
    userId,
    
    hasOrders,
    totalOrders,
    currentPage,
    totalPages,
    hasNextPage,
    hasPrevPage,
    
    fetchOrderHistory,
    loadPage,
    loadNextPage,
    loadPrevPage,
    applyFilters,
    searchByOrderId,
    filterByStatus,
    filterByPaidStatus,
    filterByDateRange,
    clearFilters,
    refreshOrders,
    findOrderById,
    getOrdersByStatus,
    getUnpaidOrders,
    getPaidOrders,
    getOrdersWithUnreadMessages,
    getTotalUnreadMessages,
    getOrderStatusName,
    getOrderStatusColor,
    clearError,
    clearOrders,
    isTokenValid
  };
}; 