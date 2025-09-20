<template>
	<PageLayout>
		<BreadCrumbs :crumbs class="x-ident ~/md:~mt-[20px]/[35px]" />

		<section
			class="~/md:~mt-[15px]/[35px] md:~md/lg:~px-[24px]/[100px] l:pl-[185px] l:pr-[154px] lg:~lg:~px-[100px]/[480px] lg:mx-0 w-full xl:pl-[185px] xl:pr-[154px] max-w-[1920px] mx-auto xl:mx-auto"
		>
			<h1
				class="x-ident title lg:text-[50px] xl:text-[69px] l:text-[64px] md:text-[35px] text-[25px] md:px-0"
			>
				Контакты
			</h1>

			<div
				class="w-full ~mt-[30px]/[50px] flex flex-col lg:flex-row gap-[60px] lg:gap-[46px] md:gap-6"
			>
				<ContactsList />
				<ContactsMap />
			</div>
		</section>

		<QuestionForm />
	</PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
import ContactsList from "@/widgets/ContactsList.vue";
import ContactsMap from "@/widgets/ContactsMap.vue";

const crumbs = [{ path: "/contacts", name: "Контакты" }];
</script>
