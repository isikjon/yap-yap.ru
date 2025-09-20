import type { TNav } from "../types/nav";
import type { TOption } from "../types/option";
import type { IPRomotion } from "../types/promotion";

export const CITIES_OPTIONS: TOption[] = [
  { id: "moscow", name: "Москва" },
  { id: "spb", name: "Санкт-Петербург" },
];

export const SEARCH_NAV: TNav[] = [
  { path: "/cart", icon: "CART" },
  { path: "/profile/favorites", icon: "HEART" },
  { path: "", icon: "USER", name: "Войти", action: "login" },
];

export const CATEGORIES = [
  {
    name: "Масла<br/> и технические<br/> жидкости",
    path: "",
    img: "/images/catalog/oil.png",
    products: [
      { name: "Масла", count: 20, link: "/catalog3" },
      { name: "Тормозные жидкости", count: 2, link: "/catalog3" },
      { name: "Смазки", count: 5, link: "/catalog3" },
      { name: "Охлаждающие жидкости", count: 10, link: "/catalog3" },
    ],
    link: "/catalog3"
  },
  {
    name: "Свечи зажигания",
    path: "",
    img: "/images/catalog/spare-parts.png",
    products: [
      { name: "Масла", count: 20, link: "/catalog_products" },
      { name: "Тормозные жидкости", count: 2, link: "/catalog_products" },
      { name: "Смазки", count: 5, link: "/catalog_products" },
      { name: "Охлаждающие жидкости", count: 10, link: "/catalog_products" },
    ],
    link: "/catalog_products"
  },
  {
    name: "Щетки стеклоочистителя",
    path: "",
    img: "/images/catalog/brush.png",
    products: [
      { name: "Масла", count: 20, link: "/catalog_products" },
      { name: "Тормозные жидкости", count: 2, link: "/catalog_products" },
      { name: "Смазки", count: 5, link: "/catalog_products" },
      { name: "Охлаждающие жидкости", count: 10, link: "/catalog_products" },
    ],
    link: "/catalog_products"
  },
  {
    name: "Автолампы",
    path: "",
    img: "/images/catalog/lamp.png",
    products: [
      { name: "Масла", count: 20, link: "/catalog_products" },
      { name: "Тормозные жидкости", count: 2, link: "/catalog_products" },
      { name: "Смазки", count: 5, link: "/catalog_products" },
      { name: "Охлаждающие жидкости", count: 10, link: "/catalog_products" },
    ],
    link: "/catalog_products"
  },
  {
    name: "Автохимия и косметика",
    path: "",
    img: "/images/catalog/chemical.png",
    products: [
      { name: "Масла", count: 20, link: "/catalog4" },
      { name: "Тормозные жидкости", count: 2, link: "/catalog4" },
      { name: "Смазки", count: 5, link: "/catalog4" },
      { name: "Охлаждающие жидкости", count: 10, link: "/catalog4" },
    ],
    link: "/catalog4"
  },
  {
    name: "Аккумуляторы",
    path: "",
    img: "/images/catalog/accumulator.png",
    products: [
      { name: "Масла", count: 20, link: "/catalog_products" },
      { name: "Тормозные жидкости", count: 2, link: "/catalog_products" },
      { name: "Смазки", count: 5, link: "/catalog_products" },
      { name: "Охлаждающие жидкости", count: 10, link: "/catalog_products" },
    ],
    link: "/catalog_products"
  },
  {
    name: "Шины и диски",
    path: "",
    img: "/images/catalog/tire.png",
    products: [
      { name: "Масла", count: 20, link: "/catalog_products" },
      { name: "Тормозные жидкости", count: 2, link: "/catalog_products" },
      { name: "Смазки", count: 5, link: "/catalog_products" },
      { name: "Охлаждающие жидкости", count: 10, link: "/catalog_products" },
    ],
    link: "/catalog_products"
  },
];

export const PROMOTIONS : IPRomotion[] = [
  {
    id: 1,
    title:'Распродажа остатков автомобильных резиновых ковров',
    description:'',
    src:'/images/main/banner.png'
  }, 
  {
    id: 2,
    title: 'Распродажа остатков дефлекторов окон',
    description:'',
    src:'/images/v2.png'
  },
    {
    id: 3,
    title: 'Приведи друга получи<br>500 руб скидку на покупку',
    description:'',
    src:'/images/v3.png'
  },
    {
    id: 4,
    title: 'При покупке комплекта для ТО фильтра+масло<br>скидка 10%',
    description:'',
    src:'/images/main/banner.png'
  }
]