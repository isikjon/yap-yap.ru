import { ref, onMounted } from 'vue';
import type { IProduct } from '../types/product';
import { getDiscountProducts } from '../api/products';

export const useDiscountProducts = () => {
  const products = ref<IProduct[]>([]);
  const loading = ref(false);
  const error = ref<string | null>(null);

  const fetchDiscountProducts = async (limit: number = 4) => {
    loading.value = true;
    error.value = null;

    try {
      const response = await getDiscountProducts(1, limit);
      products.value = response.data;
    } catch (err) {
      error.value = 'Ошибка при загрузке товаров по скидке';
      console.error('Ошибка загрузки товаров по скидке:', err);
    } finally {
      loading.value = false;
    }
  };

  onMounted(() => {
    fetchDiscountProducts();
  });

  return {
    products,
    loading,
    error,
    fetchDiscountProducts
  };
}; 