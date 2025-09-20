<template>
	<div class="w-full">
		<h1 class="title md:px-0">Данные профиля</h1>

		<!-- Loader -->
		<div v-if="loading" class="flex justify-center items-center mt-8">
			<BaseLoader text="Загрузка профиля..." :show-text="true" />
		</div>

		<!-- Error -->
		<div
			v-else-if="error"
			class="mt-8 p-4 bg-red-100 border border-red-300 rounded text-red-700"
		>
			<p>{{ error }}</p>
			<BaseButton @click="loadProfile" class="mt-3">
				<span class="text-sm">Повторить</span>
			</BaseButton>
		</div>

		<!-- Not authorized -->
		<div
			v-else-if="!isAuthorized"
			class="mt-8 p-4 bg-yellow-100 border border-yellow-300 rounded moon-text-yellow-700"
		>
			<p>Вы не авторизованы. Пожалуйста, войдите в систему.</p>
		</div>

		<!-- Profile data -->
		<div v-else class="flex flex-col mt-8">
			<div class="flex-1 w-full">
				<div class="w-full divide-y divide-grey-50">
					<ProfileField
						v-for="field in fields"
						:key="field.key"
						v-model="form[field.key]"
						:label="field.label"
						:type="field.type"
						:editing="editing[field.key]"
						:disabled="
							field.key === 'email' ||
							field.key === 'phone' ||
							field.key === 'email2'
						"
						:show-change-button="field.key === 'email'"
						@edit="startEdit(field.key)"
						@done="stopEdit(field.key)"
						@change="handleFieldChange(field.key)"
					/>
				</div>
			</div>
		</div>

		<BaseButton
			v-if="isAuthorized"
			class="w-full min-[930px]:w-[270px] mt-9 uppercase"
			:disabled="loading"
			@click="saveProfile"
		>
			<span class="text-lg">{{
				loading ? "СОХРАНЕНИЕ..." : "СОХРАНИТЬ"
			}}</span>
		</BaseButton>

		<!-- Change Email Modal -->
		<ChangeEmailModal
			:show="showChangeEmailModal"
			@close="showChangeEmailModal = false"
			@success="onEmailChangeSuccess"
		/>
	</div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, watch } from "vue";
import ProfileField from "@/widgets/profile/ProfileField.vue";
import ChangeEmailModal from "@/features/profile/ui/ChangeEmailModal.vue";
import { BaseButton, BaseLoader } from "@/shared/ui";
import { useProfile } from "@/shared/composables";

const {
	loading,
	error,
	userProfile,
	isAuthorized,
	updateProfile,
	initProfile,
	clearError,
} = useProfile();

interface ProfileForm {
	[key: string]: string;
	firstName: string;
	lastName: string;
	middleName: string;
	email: string;
	phone: string;
	email2: string;
}

interface ProfileEditing {
	[key: string]: boolean;
	firstName: boolean;
	lastName: boolean;
	middleName: boolean;
	email: boolean;
	phone: boolean;
	email2: boolean;
}

const fields = [
	{ key: "firstName", label: "Имя", type: "text" },
	{ key: "lastName", label: "Фамилия", type: "text" },
	{ key: "middleName", label: "Отчество", type: "text" },
	{ key: "email", label: "Почта", type: "email" },
	// { key: "phone", label: "Телефон", type: "tel" },
	// { key: "email2", label: "Дополнительная почта", type: "email" },
];

const form = reactive<ProfileForm>({
	firstName: "",
	lastName: "",
	middleName: "",
	email: "",
	phone: "",
	email2: "",
});

const editing = reactive<ProfileEditing>({
	firstName: false,
	lastName: false,
	middleName: false,
	email: false,
	phone: false,
	email2: false,
});

const showChangeEmailModal = ref(false);

watch(
	userProfile,
	(newProfile) => {
		if (newProfile) {
			form.firstName = newProfile.name || "";
			form.lastName = newProfile.surname || "";
			form.middleName = newProfile.patronymic || "";
			form.email = newProfile.email || "";
			form.phone = newProfile.phone || "";
			form.email2 = "";
		}
	},
	{ immediate: true }
);

const loadProfile = async () => {
	clearError();
	await initProfile();
};

function startEdit(key: string) {
	editing[key] = true;
}

function stopEdit(key: string) {
	editing[key] = false;
}

const handleFieldChange = (fieldKey: string) => {
	if (fieldKey === "email") {
		showChangeEmailModal.value = true;
	}
};

const onEmailChangeSuccess = () => {
	console.log("Email changed successfully");
};

const saveProfile = async () => {
	if (!isAuthorized) return;

	try {
		const response = await updateProfile(
			form.firstName || undefined,
			form.lastName || undefined,
			form.middleName || undefined
		);

		if (response?.success) {
			console.log("Profile updated successfully:", response.message);
		}
	} catch (err) {
		console.error("Error saving profile:", err);
	}
};

onMounted(() => {
	loadProfile();
});
</script>
