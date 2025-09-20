import { defineStore } from "pinia";
import { ref, computed } from "vue";
import Cookies from "universal-cookie";

const cookies = new Cookies();

export const useCookieStore = defineStore("cookie", () => {
  const accessToken = ref<string | false>(cookies.get("accessToken") || false);

  const getAccessToken = computed(() => accessToken.value);

  const setAccessToken = (token: string) => {
    cookies.set("accessToken", token, {
      maxAge: 60 * 60 * 24 * 7,
      path: "/",
      secure: true,
      sameSite: "strict",
    });
    accessToken.value = token;
  };

  const removeAccessToken = () => {
    cookies.remove("accessToken", { path: "/" });
    accessToken.value = false;
  };

  return {
    accessToken,
    getAccessToken,
    setAccessToken,
    removeAccessToken,
  };
});
