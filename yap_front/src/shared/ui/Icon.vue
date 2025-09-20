<template>
  <component :is="Icons[icon]" />
</template>

<script lang="ts" setup>
import { defineAsyncComponent } from "vue";
import type { TIcon } from "@/shared/types/icons";

const ARROW = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Arrow.vue")
);
const CALENDAR = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Calendar.vue")
);
const MOON = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Moon.vue")
);
const WHATSAPP = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Whatsapp.vue")
);
const MENU = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Menu.vue")
);
const SEARCH = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Search.vue")
);
const CART = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Cart.vue")
);
const HEART = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Heart.vue")
);
const USER = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/User.vue")
);
const ARROW_FULL = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/ArrowFull.vue")
);
const CLOSE = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Close.vue")
);
const BOX = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Box.vue")
);
const CAR = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Car.vue")
);
const CARD = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Card.vue")
);
const IMAGE = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Image.vue")
);
const LOGOUT = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Logout.vue")
);
const MAP_MARKER = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/MapMarker.vue")
);
const PROFILE = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Profile.vue")
);
const HEART_FILLED = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/HeartFilled.vue")
);
const PENCIL = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Pencil.vue")
);
const CHECK = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Check.vue")
);
const CHAT = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Chat.vue")
);
const INSTRUMENTS = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Instruments.vue")
);
const FILTER = defineAsyncComponent(
  async () => await import("@/shared/ui/icons/Filter.vue")
);

const Icons = {
  ARROW,
  CALENDAR,
  MOON,
  WHATSAPP,
  MENU,
  SEARCH,
  CART,
  HEART,
  USER,
  ARROW_FULL,
  CLOSE,
  BOX,
  CAR,
  CARD,
  IMAGE,
  LOGOUT,
  MAP_MARKER,
  PROFILE,
  HEART_FILLED,
  PENCIL,
  CHECK,
  CHAT,
  INSTRUMENTS,
  FILTER,
};

defineProps<{
  icon: TIcon;
}>();
</script>
