import { ref, computed } from 'vue';
import { getProduct, getUcatsProduct } from '../api/products';
import type { IProductDetailed, IUcatsProductDetailed } from '../types/product';
import { useCatalog } from './useCatalog';
import { useUcatsPrices } from './useUcatsPrices';

export function useProduct() {
  const product = ref<IProductDetailed | IUcatsProductDetailed | null>(null);
  const loading = ref(false);
  const error = ref<string | null>(null);

  const { catalogItems, loadCatalog } = useCatalog(true); 
  const { 
    prices: ucatsPrices, 
    loading: pricesLoading, 
    error: pricesError, 
    fetchPrices, 
    clearPrices,
    bestPrice,
    priceOffers,
    totalOffers,
    hasOffers
  } = useUcatsPrices();

  const fetchProduct = async (id: string | number) => {
    loading.value = true;
    error.value = null;
    clearPrices();
    
    try {
      if (typeof id === 'string' && id.startsWith('ucats_')) {
        const catalogType = extractCatalogTypeFromUcatsId(id);
        
        if (!catalogType) {
          throw new Error('Не удалось определить тип каталога из ID товара');
        }
        
        await loadCatalog();
        
        const response = await getUcatsProduct({
          id: id,
          catalog_type: catalogType,
          group: undefined 
        });
        
        if (response.success) {
          const rawProduct = response.product;
          
          if (!rawProduct.ucats_data && rawProduct.catalog_type) {
            rawProduct.ucats_data = {
              catalog_type: rawProduct.catalog_type,
              group: rawProduct.group || '',
              endpoint: '',
              resolved_group: rawProduct.group || '',
              product_index: 0
            };
          }
          
          product.value = rawProduct;
          
          const ucatsProduct = rawProduct as IUcatsProductDetailed;
          if (ucatsProduct.article && ucatsProduct.manufacturer) {
            await fetchPrices(ucatsProduct.article, ucatsProduct.manufacturer);
          }
        } else {
          error.value = 'Ошибка при загрузке ucats товара';
        }
      } else {
        const numericId = typeof id === 'string' ? Number(id) : id;
        if (isNaN(numericId)) {
          throw new Error('Некорректный ID товара');
        }
        
        const response = await getProduct(numericId);
        if (response.success) {
          product.value = response.product;
        } else {
          error.value = 'Ошибка при загрузке товара';
        }
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при загрузке товара';
      console.error('Error fetching product:', err);
    } finally {
      loading.value = false;
    }
  };

  const extractCatalogTypeFromUcatsId = (productId: string): string | null => {
    const knownCatalogTypes = [
      'kolpaki',
      'shiny', 
      'kolesnye-diski',
      'avtoximiya',
      'akkumulyatory',
      'avtoaksessuary',
      'to'
    ];
    
    const match = productId.match(/^ucats_(.+)_\d+$/);
    if (!match) return null;
    
    const middlePart = match[1]; 
    
    for (const catalogType of knownCatalogTypes) {
      const normalizedCatalogType = catalogType.replace('-', '_'); 
      
      if (middlePart === catalogType || middlePart === normalizedCatalogType) {
        return catalogType;
      }
      
      if (middlePart.startsWith(normalizedCatalogType + '_')) {
        return catalogType;
      }
    }
    
    const parts = middlePart.split('_');
    const firstPart = parts[0];
    
    const catalogTypeMapping: Record<string, string> = {
      'diski': 'kolesnye-diski',
      'to': 'to'
    };
    
    return catalogTypeMapping[firstPart] || firstPart;
  };

  const mainImage = computed(() => {
    if (!product.value?.images?.length) return '';
    return product.value.images[0].url;
  });

  const currentPrice = computed(() => {
    if (product.value && 'source' in product.value && product.value.source === 'ucats') {
      return bestPrice.value ? {
        price: bestPrice.value.price,
        price_formatted: bestPrice.value.price_formatted,
        storage_name: bestPrice.value.storage_name,
        exist: bestPrice.value.exist,
        time_to_exe: bestPrice.value.time_to_exe
      } : null;
    }
    
    if (!product.value?.price_offers?.length) return null;
    return product.value.price_offers[0];
  });

  const isUcatsProduct = computed((): boolean | undefined => {
    if (!product.value) return undefined;
    return 'source' in product.value && product.value.source === 'ucats';
  });

  const breadcrumbs = computed(() => {
    if (!product.value) return [];
    
    const baseCrumbs = [
      { path: '/catalog_categories', name: 'Каталог' }
    ];
    
    if ('source' in product.value && product.value.source === 'ucats') {
      const ucatsProduct = product.value as IUcatsProductDetailed;
      
      const findCategoryByAlias = (items: any[], alias: string): any => {
        for (const item of items) {
          if (item.alias === alias || item.id === alias) {
            return item;
          }
          if (item.subcategories) {
            const found = findCategoryByAlias(item.subcategories, alias);
            if (found) return found;
          }
        }
        return null;
      };
      
      if (catalogItems.value.length && ucatsProduct.ucats_data) {
        const catalogType = ucatsProduct.ucats_data.catalog_type;
        const group = ucatsProduct.ucats_data.group;
        
        const parentCategory = findCategoryByAlias(catalogItems.value, catalogType);
        if (parentCategory) {
          baseCrumbs.push({
            path: `/catalog_ucats_products/${catalogType}`,
            name: parentCategory.name
          });
          
          if (group) {
            const subcategory = findCategoryByAlias(parentCategory.subcategories || [], group);
            if (subcategory) {
              baseCrumbs.push({
                path: `/catalog_ucats_products/${catalogType}/${group}`,
                name: subcategory.name
              });
            }
          }
        }
      }
    } else {
      const standardProduct = product.value as IProductDetailed;
      baseCrumbs.push({
        path: `/catalog_products/${standardProduct.category.id}`,
        name: standardProduct.category.name
      });
    }
    
    baseCrumbs.push({
      path: `/product/${product.value.id}`,
      name: product.value.name
    });
    
    return baseCrumbs;
  });

  return {
    product,
    loading,
    error,
    fetchProduct,
    mainImage,
    currentPrice,
    breadcrumbs,
    ucatsPrices,
    pricesLoading,
    pricesError,
    bestPrice,
    priceOffers,
    totalOffers,
    hasOffers,
    isUcatsProduct
  };
} 