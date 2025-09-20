import type { RouteRecordRaw } from "vue-router";

export const routes: RouteRecordRaw[] = [
  {
    path: "/",
    name: "Home",
    component: () => import("@/pages/Home.vue"),
  },
  {
    path: "/to_catalog",
    name: "ToCatalogProducts",
    component: () => import("@/pages/CatalogProducts.vue"),
  },
  {
    path: "/contacts",
    name: "Contacts",
    component: () => import("@/pages/Contacts.vue"),
  },
  {
    path: "/faq",
    name: "FAQ",
    component: () => import("@/pages/FAQ.vue"),
  },
  {
    path: "/about",
    name: "About",
    component: () => import("@/pages/About.vue"),
  },
  {
    path: "/payment-delivery",
    name: "PaymentDelivery",
    component: () => import("@/pages/PaymentDelivery.vue"),
  },
  {
    path: "/promotions",
    name: "Promotions",
    component: () => import("@/pages/Promotions.vue"),
  },
  {
    path: "/reviews",
    name: "Reviews",
    component: () => import("@/pages/Reviews.vue"),
  },
  {
    path: "/warranty-returns",
    name: "WarrantyReturns",
    component: () => import("@/pages/WarrantyReturns.vue"),
  },
  {
    path: "/catalog_categories",
    name: "CatalogCategories",
    component: () => import("@/pages/CatalogCategories.vue"),
  },
  {
    path: "/catalog_categories/to",
    name: "CatalogCategoriesTO",
    component: () => import("@/pages/CatalogCategories.vue"),
  },
  {
    path: "/standard_catalog_categories",
    name: "StandardCatalogCategories",
    component: () => import("@/pages/CatalogCategories.vue"),
  },
  {
    path: "/catalog_ucats_products/:catalogType/:group",
    name: "UcatsCategoryProducts",
    component: () => import("@/pages/CatalogProducts.vue"),
  },
  {
    path: "/catalog_ucats_products/:catalogType",
    name: "UcatsMainCategoryProducts", 
    component: () => import("@/pages/CatalogProducts.vue"),
  },
  {
    path: "/standard_catalog_products/:categoryId/:subcategoryId?",
    name: "StandardCategoryProducts",
    component: () => import("@/pages/CatalogProducts.vue"),
  },
  {
    path: "/catalog_products/:categoryId",
    name: "CategoryProducts",
    component: () => import("@/pages/CatalogProducts.vue"),
  },
  {
    path: "/catalog_products",
    name: "CatalogProducts",
    component: () => import("@/pages/CatalogProducts.vue"),
  },
  {
    path: "/catalog2",
    name: "Catalog2",
    component: () => import("@/pages/Catalog2.vue"),
  },
  {
    path: "/catalog3",
    name: "Catalog3",
    component: () => import("@/pages/Catalog3.vue"),
  },
  {
    path: "/catalog4",
    name: "Catalog4",
    component: () => import("@/pages/Catalog4.vue"),
  },
  {
    path: "/product/:id",
    name: "Product",
    component: () => import("@/pages/Product.vue"),
  },
  {
    path: "/cart",
    name: "Cart",
    component: () => import("@/pages/Cart.vue"),
  },
  {
    path: "/auth",
    name: "Auth",
    component: () => import("@/pages/Auth.vue"),
  },
  {
    path: "/profile",
    name: "Profile",
    component: () => import("@/pages/profile/index.vue"),
    children: [
      {
        path: "",
        name: "ProfileData",
        component: () => import("@/pages/profile/Profile.vue"),
      },
      {
        path: "addresses",
        name: "ProfileAddresses",
        component: () => import("@/pages/profile/ProfileAddresses.vue"),
      },
      {
        path: "payment",
        name: "ProfileCards",
        component: () => import("@/pages/profile/ProfileCards.vue"),
      },
      {
        path: "garage",
        name: "ProfileGarage",
        component: () => import("@/pages/profile/ProfileGarage.vue"),
      },
      {
        path: "favorites",
        name: "ProfileFavorite",
        component: () => import("@/pages/profile/ProfileFavorite.vue"),
      },
      {
        path: "orders",
        name: "ProfileOrders",
        component: () => import("@/pages/profile/ProfileOrders.vue"),
      },
    ],
  },
  {
    path: "/404",
    name: "404",
    component: () => import("@/pages/404.vue"),
  },
  {
    path: "/:catchAll(.*)",
    name: "NotFound",
    component: () => import("@/pages/404.vue"),
  },
];
