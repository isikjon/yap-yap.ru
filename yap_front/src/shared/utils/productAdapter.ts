import type { IProduct, IRelatedProduct, IUcatsProductDetailed } from '../types/product';
import { getImageUrl } from '../config/api';

export interface IProductCard {
  id: number | string;
  name: string;
  code: string;
  brand: string;
  inStock: boolean;
  isForOrder: boolean;
  price: number | null;
  oldPrice?: number | null;
  discount: number | null;
  labels: string[];
  isFavorite?: boolean;
  image?: string;
  source?: string; 
  catalogType?: string;
  group?: string;
  isToProduct?: boolean;
}

export const adaptProductForCard = (apiProduct: IProduct): IProductCard => {
  const labels: string[] = [];
  
  if (apiProduct.sticker && apiProduct.sticker.value) {
    labels.push(apiProduct.sticker.value);
  }
  
  let source = 'standard';
  let isToProduct = false;
  
  if (typeof apiProduct.id === 'string') {
    if (apiProduct.id.startsWith('ucats_to_')) {
      source = 'ucats_to';
      isToProduct = true;
    } else if (apiProduct.id.startsWith('ucats_')) {
      source = 'ucats';
    }
  }
  
  let imageUrl = apiProduct.image;
  if (source === 'ucats_to' && Array.isArray((apiProduct as any).images) && (apiProduct as any).images.length > 0) {
    imageUrl = (apiProduct as any).images[0].url;
  }
  
  return {
    id: apiProduct.id,
    name: apiProduct.name,
    code: apiProduct.article || '',
    brand: apiProduct.manufacturer,
    inStock: apiProduct.exist > 0,
    isForOrder: apiProduct.exist === 0,
    price: apiProduct.price,
    oldPrice: apiProduct.price_crossed_out > 0 ? apiProduct.price_crossed_out : undefined,
    discount: apiProduct.discount_percent > 0 ? apiProduct.discount_percent : null,
    labels,
    isFavorite: false,
    image: getImageUrl(imageUrl),
    source: source,
    catalogType: source === 'ucats_to' ? 'to' : undefined,
    isToProduct: isToProduct
  };
};

export const adaptUcatsProductForCard = (ucatsProduct: IUcatsProductDetailed): IProductCard => {
  const labels: string[] = [];
  
  if (ucatsProduct.stickers.length > 0) {
    ucatsProduct.stickers.forEach(sticker => {
      if (sticker.value) {
        labels.push(sticker.value);
      }
    });
  }
  
  const firstOffer = ucatsProduct.price_offers[0];
  
  const result = {
    id: ucatsProduct.id,
    name: ucatsProduct.name,
    code: ucatsProduct.article || '',
    brand: ucatsProduct.manufacturer,
    inStock: firstOffer ? firstOffer.exist > 0 : false,
    isForOrder: firstOffer ? firstOffer.exist === 0 : true,
    price: firstOffer ? firstOffer.price : null,
    oldPrice: firstOffer && firstOffer.price_crossed_out > 0 ? firstOffer.price_crossed_out : undefined,
    discount: firstOffer && firstOffer.discount_percent > 0 ? firstOffer.discount_percent : null,
    labels,
    isFavorite: false,
    image: ucatsProduct.images.length > 0 ? ucatsProduct.images[0].url : undefined,
    source: 'ucats',
    catalogType: ucatsProduct.ucats_data?.catalog_type,
    group: ucatsProduct.ucats_data?.group || ucatsProduct.ucats_data?.resolved_group
  };
  
  return result;
};

export const adaptUcatsRelatedProductForCard = (relatedProduct: any, parentProduct: IUcatsProductDetailed): IProductCard => {
  return {
    id: relatedProduct.id,
    name: relatedProduct.name,
    code: relatedProduct.article || '',
    brand: relatedProduct.manufacturer || '',
    inStock: relatedProduct.exist > 0 || true,
    isForOrder: relatedProduct.exist === 0 || false,
    price: relatedProduct.price || null,
    oldPrice: relatedProduct.price_crossed_out > 0 ? relatedProduct.price_crossed_out : undefined,
    discount: relatedProduct.discount_percent > 0 ? relatedProduct.discount_percent : null,
    labels: [],
    isFavorite: false,
    image: relatedProduct.image ? getImageUrl(relatedProduct.image) : undefined,
    source: 'ucats',
    catalogType: parentProduct.ucats_data?.catalog_type,
    group: parentProduct.ucats_data?.group || parentProduct.ucats_data?.resolved_group
  };
};

export const adaptRelatedProductForCard = (relatedProduct: IRelatedProduct | any, parentProduct?: IUcatsProductDetailed): IProductCard => {
  if (parentProduct && 'ucats_data' in parentProduct) {
    return adaptUcatsRelatedProductForCard(relatedProduct, parentProduct);
  }
  
  if (typeof relatedProduct.id === 'string' && relatedProduct.id.startsWith('ucats_')) {
    const catalogTypeMatch = relatedProduct.id.match(/^ucats_(.+)_\d+$/);
    const catalogType = catalogTypeMatch ? catalogTypeMatch[1].replace('_', '-') : undefined;
    
    return {
      id: relatedProduct.id,
      name: relatedProduct.name,
      code: relatedProduct.article || '',
      brand: relatedProduct.manufacturer || '',
      inStock: relatedProduct.exist > 0 || true,
      isForOrder: relatedProduct.exist === 0 || false,
      price: relatedProduct.price || null,
      oldPrice: relatedProduct.price_crossed_out > 0 ? relatedProduct.price_crossed_out : undefined,
      discount: relatedProduct.discount_percent > 0 ? relatedProduct.discount_percent : null,
      labels: [],
      isFavorite: false,
      image: relatedProduct.image ? getImageUrl(relatedProduct.image) : undefined,
      source: 'ucats',
      catalogType: catalogType
    };
  }

  return {
    id: relatedProduct.id,
    name: relatedProduct.name,
    code: relatedProduct.article || '',
    brand: relatedProduct.manufacturer || '',
    inStock: relatedProduct.exist > 0 || true,
    isForOrder: relatedProduct.exist === 0 || false,
    price: relatedProduct.price || null,
    oldPrice: relatedProduct.price_crossed_out > 0 ? relatedProduct.price_crossed_out : undefined,
    discount: relatedProduct.discount_percent > 0 ? relatedProduct.discount_percent : null,
    labels: [],
    isFavorite: false,
    image: getImageUrl(relatedProduct.image),
    source: 'standard'
  };
}; 