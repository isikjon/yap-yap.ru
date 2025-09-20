<template>
  <div
    class="moon-bg-dark min-[930px]:bg-grey-100 min-[930px]:p-5 min-[930px]:rounded-2xl w-full min-[930px]:w-[267px] self-start"
  >
    <div class="mb-4 hidden min-[930px]:flex items-center gap-4">
      <div v-if="userProfile">
        <div class="text-sm font-medium">{{ userProfile.name || 'Не указано' }}</div>
        <div class="text-sm text-grey-700">{{ userProfile.surname || '' }} {{ userProfile.patronymic || '' }}</div>
        <div class="text-xs text-grey-500 mt-1">
          {{ userProfile.email }}
        </div>
      </div>
      <div v-else-if="loading">
        <div class="text-sm text-grey-500">Загрузка...</div>
      </div>
      <div v-else>
        <div class="text-sm text-grey-500">Гость</div>
      </div>
    </div>
    <ul
      class="flex flex-col gap-2 max-[930px]:divide-y max-[930px]:divide-grey-50"
    >
      <li v-for="item in PROFILE_MENU" :key="item.title">
        <RouterLink
          v-if="item.to !== '/'"
          :to="item.to"
          class="flex items-center gap-3 mt-2 transition-colors duration-200"
          :class="{ 'text-blue': $route.path.endsWith(item.to) }"
        >
          <Icon :icon="item.icon" />
          <span class="text-sm md:text-base">{{ item.title }}</span>
        </RouterLink>
        <button
          v-else
          class="flex items-center gap-3 mt-2 transition-colors duration-200 w-full"
          @click="handleLogout"
        >
          <Icon :icon="item.icon" />
          <span class="text-sm md:text-base">{{ item.title }}</span>
        </button>
      </li>
    </ul>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from "vue";
import { useCookieStore } from "@/App/store";
import { useProfile, useAuth } from "@/shared/composables";
import type { TIcon } from "@/shared/types/icons";
import { Icon } from "@/shared/ui";
import { useRouter } from "vue-router";

interface ProfileMenuItem {
  title: string;
  icon: TIcon;
  to: string;
}

const cookieStore = useCookieStore();
const router = useRouter();
const { userProfile, loading, initProfile } = useProfile();
const { logout } = useAuth();

const handleLogout = async () => {
  try {
    await logout();
    
    cookieStore.removeAccessToken();
    
    router.push("/");
  } catch (error) {
    console.error('Error during logout:', error);
    
  cookieStore.removeAccessToken();
  router.push("/");
  }
};

const PROFILE_MENU: ProfileMenuItem[] = [
  {
    title: "Данные профиля",
    icon: "PROFILE",
    to: "/profile",
  },
  {
    title: "История заказов",
    icon: "BOX",
    to: "/profile/orders",
  },
  // {
  //   title: "Адреса",
  //   icon: "MAP_MARKER",
  //   to: "/profile/addresses",
  // },
  {
    title: "Избранное",
    icon: "HEART_FILLED",
    to: "/profile/favorites",
  },
  {
    title: "Гараж",
    icon: "CAR",
    to: "/profile/garage",
  },
  // {
  //   title: "Способ оплаты",
  //   icon: "CARD",
  //   to: "/profile/payment",
  // },
  {
    title: "Выход",
    icon: "LOGOUT",
    to: "/",
  },
];

onMounted(() => {
  initProfile();
});
</script>

<style scoped></style>
