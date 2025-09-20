export * from './formatCategoryName';
export * from './catalogAdapter';
export * from './auth';

export const getCategoryPath = (category: any, parentCategory?: any, isStandardCatalog: boolean = false): string => {
  if (category.alias === 'to') {
    return '/catalog_categories/to';
  }
  
  if (isStandardCatalog) {
    if (parentCategory) {
      return `/standard_catalog_products/${parentCategory.id}/${category.id}`;
    }
    return `/standard_catalog_products/${category.id}`;
  }
  
  if (parentCategory && typeof parentCategory.id === 'string' && parentCategory.hasOwnProperty('ucats_type') && typeof category.id === 'string') {
    return `/catalog_ucats_products/${parentCategory.alias}/${category.id}`;
  }
  
  if (typeof category.id === 'string' && category.hasOwnProperty('ucats_type')) {
    return `/catalog_ucats_products/${category.alias}`;
  }
  
  return `/catalog_products/${category.id}`;
}; 