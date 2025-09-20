<template>
  <Header />
  <main class="flex flex-col">
    <Search />
    <div class="mt-12 x-ident">
      <div class="flex flex-col min-[930px]:flex-row gap-6">
        <ProfileSideMenu />
        <div class="flex-1">
          <slot></slot>
        </div>
      </div>
    </div>
  </main>
  <Footer />
</template>

<script setup lang="ts">
import Header from "@/widgets/Header.vue";
import Footer from "@/widgets/Footer.vue";
import Search from "@/widgets/Search.vue";
import ProfileSideMenu from "@/widgets/profile/ProfileSideMenu.vue";
</script>
