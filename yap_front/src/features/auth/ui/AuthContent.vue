<template>
	<div class="w-full mt-16 md:mt-24 px-4 md:px-0">
		<div class="w-full max-w-[367px] mx-auto">
			<Transition name="fade" mode="out-in">
				<div v-if="step === 1" :key="1">
					<h1
						class="text-2xl md:text-4xl font-bold mb-6 md:mb-7 text-center md:text-left"
					>
						Войти
					</h1>
					<p
						class="text-sm md:text-base mb-6 md:mb-8 text-center md:text-left"
					>
						Введите ваши данные для входа или регистрации
					</p>
					<form
						@submit.prevent="onSubmit"
						class="flex flex-col gap-2.5"
					>
						<BaseInput
							v-model="fullName"
							v-bind="fullNameAttrs"
							placeholder="Иван Иванов"
							:error="errors.fullName"
							label="Имя Фамилия"
						/>
						<BaseInput
							v-model="email"
							v-bind="emailAttrs"
							placeholder="pochta@mail.ru"
							:error="errors.email"
							label="Email"
						/>
						<!-- Поле телефона временно скрыто -->
						<!-- <BaseInputPhone
              v-model="phone"
              v-bind="phoneAttrs"
              placeholder="+7 999 999 99 99"
              :error="errors.phone"
            /> -->
						<BaseButton
							type="submit"
							class="mt-5 uppercase"
							:disabled="authLoading"
						>
							<span class="text-base md:text-lg">
								{{
									authLoading ? "отправка..." : "получить код"
								}}
							</span>
						</BaseButton>
					</form>
					<p
						v-if="authError"
						class="text-red-900 text-sm mt-3 text-center md:text-left"
					>
						{{ authError }}
					</p>
					<p
						class="text-grey-700 text-xs mt-5 text-center md:text-left"
					>
						Отправляя свои данные, вы принимаете
						<RouterLink to="/" class="text-blue"
							>пользовательское соглашение</RouterLink
						>
					</p>
				</div>
				<div v-else-if="step === 2" :key="2">
					<Icon
						icon="ARROW_FULL"
						class="mb-4 cursor-pointer rotate-180 text-blue_light w-6 h-6 md:w-8 md:h-8"
						@click="goBack"
					/>
					<h1
						class="text-2xl md:text-4xl font-bold text-center md:text-left"
					>
						Подтвердите email
					</h1>
					<h2
						class="text-lg md:text-2xl font-bold text-blue mt-2 text-center md:text-left break-all"
					>
						{{ email }}
					</h2>
					<p
						class="text-sm md:text-base my-6 md:my-9 text-center md:text-left"
					>
						Отправили код подтверждения на вашу почту
					</p>
					<form
						@submit.prevent="onSubmitCode"
						class="flex flex-col items-center md:items-start"
					>
						<div class="w-full overflow-x-auto">
							<BaseInputCode
								v-model="smsCode"
								:error="codeError"
								class="mb-6 md:mb-9"
							/>
						</div>
						<p
							v-if="codeError"
							class="mb-4 text-red-900 text-sm md:text-base text-center md:text-left"
						>
							{{ codeError }}
						</p>
						<p
							v-if="timeLeft > 0"
							class="text-sm md:text-base mb-4 text-blue text-center md:text-left"
						>
							Запросить следующий код возможно через
							{{ formatTime(timeLeft) }}
						</p>
						<button
							v-else
							type="button"
							class="mb-4 text-blue text-sm md:text-base cursor-pointer hover:underline"
							@click="requestNewCode"
						>
							Получить код повторно
						</button>
						<p
							class="mb-4 text-sm md:text-base text-grey-700 text-center md:text-left"
						>
							Не получили код? Проверьте папку спам или свяжитесь
							с нами по телефону
							<a
								href="tel:+79999676429"
								class="font-bold text-blue"
								>+7 999 967 6429</a
							>
						</p>
						<BaseButton
							type="submit"
							class="w-full uppercase"
							:disabled="authLoading"
						>
							<span class="text-base md:text-lg">
								{{
									authLoading
										? "проверка..."
										: "подтвердить email"
								}}
							</span>
						</BaseButton>
					</form>
				</div>
				<div v-else-if="step === 3" :key="3">
					<div class="text-center">
						<div
							class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4"
						>
							<Icon icon="CHECK" class="w-8 h-8 text-green-600" />
						</div>
						<h1 class="text-xl md:text-2xl font-bold mb-4">
							{{
								authData?.is_new_user
									? "Регистрация завершена!"
									: "Добро пожаловать!"
							}}
						</h1>
						<p class="text-sm md:text-base text-grey-700 mb-6">
							{{
								authData?.message ||
								"Вы успешно вошли в систему"
							}}
						</p>
						<BaseButton
							class="w-full uppercase"
							@click="goToProfile"
						>
							<span class="text-base md:text-lg">продолжить</span>
						</BaseButton>
					</div>
				</div>
			</Transition>
		</div>
	</div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";
import { BaseInput, BaseButton, BaseInputCode, Icon } from "@/shared/ui";
import { useForm } from "vee-validate";
import { useModalStore } from "@/App/store";
import { useAuth } from "@/shared/composables";
import * as yup from "yup";

const modalStore = useModalStore();
const {
	loading: authLoading,
	error: authError,
	authData,
	sendCode,
	authenticate,
	clearError,
	clearSessionData,
	navigateToProfile,
} = useAuth();

const timeInSeconds = 300; // 5 минут
const step = ref(1);
const timeLeft = ref(0);
const timer = ref<number | null>(null);
const codeError = ref<string>();

const schema = yup.object({
	fullName: yup
		.string()
		.matches(/^[A-Za-zА-Яа-яЁё\s]+$/, "Допустимы только буквы и пробелы")
		.test(
			"has-two-words",
			"Введите имя и фамилию через пробел",
			(value) => {
				if (!value) return false;
				const words = value.trim().split(/\s+/);
				return words.length >= 2;
			}
		)
		.required("Имя и фамилия обязательны"),
	email: yup.string().email("Неверный email").required("Email обязательно"),
	// phone: yup
	//   .string()
	//   .matches(
	//     /^(\+7|8)[-\s]?\(?\d{3}\)?[\s.-]?\d{3}[\s.-]?\d{2}[\s.-]?\d{2}$/,
	//     "Неверный формат номера телефона"
	//   )
	//   .required("Номер телефона обязательно"),
});

const codeSchema = yup.object({
	smsCode: yup.string().matches(/^\d{4}$/, "Код должен состоять из 4 цифр"),
});

const { handleSubmit, defineField, errors } = useForm({
	validationSchema: schema,
});

const { handleSubmit: handleCodeSubmit, defineField: defineCodeField } =
	useForm({
		validationSchema: codeSchema,
		validateOnMount: false,
	});

const [fullName, fullNameAttrs] = defineField("fullName");
const [email, emailAttrs] = defineField("email");
// const [phone, phoneAttrs] = defineField("phone");

const [smsCode] = defineCodeField("smsCode");

const parseFullName = (fullName: string) => {
	const words = fullName.trim().split(/\s+/);
	const name = words[0] || "";
	const surname = words.slice(1).join(" ") || "";
	return { name, surname };
};

const onSubmit = handleSubmit(async (values) => {
	console.log("🚀 [AUTH] First form submitted:", values);
	clearError();

	console.log("📞 [AUTH] Вызываем sendCode для:", values.email);
	const response = await sendCode(values.email);

	if (response) {
		console.log("✅ [AUTH] Code sent successfully:", response);
		console.log("🔍 [AUTH] Проверяем generated_code в ответе:", response.generated_code);
		console.log("📋 [AUTH] Текущее значение smsCode ДО обработки:", smsCode.value);
		
		// ЗДЕСЬ НЕ ДОЛЖНО БЫТЬ АВТОЗАПОЛНЕНИЯ!
		console.log("🚫 [AUTH] НЕ заполняем код автоматически - пользователь должен ввести сам");
		
		console.log("📋 [AUTH] Текущее значение smsCode ПОСЛЕ обработки:", smsCode.value);

		step.value = 2;
		startTimer();
	}
});

const onSubmitCode = handleCodeSubmit(async (values) => {
	console.log("Code form submitted:", values.smsCode);
	clearError();
	codeError.value = undefined;

	const { name, surname } = parseFullName(fullName.value);

	const response = await authenticate(values.smsCode, name, surname);

	if (response) {
		console.log("Authentication successful:", response);
		step.value = 3;
		stopTimer();
	} else {
		codeError.value = authError.value || "Неверный код подтверждения";
	}
});

const requestNewCode = async () => {
	if (!email.value) return;

	clearError();
	const response = await sendCode(email.value);

	if (response) {
		startTimer();
	}
};

const goBack = () => {
	step.value = 1;
	stopTimer();
	clearError();
	clearSessionData();
	codeError.value = undefined;
};

const goToProfile = () => {
	modalStore.closeSideModal();
	navigateToProfile();
};

const formatTime = (seconds: number): string => {
	const minutes = Math.floor(seconds / 60);
	const remainingSeconds = seconds % 60;
	return `${minutes.toString().padStart(2, "0")}:${remainingSeconds.toString().padStart(2, "0")}`;
};

const startTimer = () => {
	timeLeft.value = timeInSeconds;
	timer.value = window.setInterval(() => {
		timeLeft.value--;
		if (timeLeft.value <= 0) {
			stopTimer();
		}
	}, 1000);
};

const stopTimer = () => {
	if (timer.value) {
		clearInterval(timer.value);
		timer.value = null;
	}
	timeLeft.value = 0;
};

onMounted(() => {
	step.value = 1;
	stopTimer();
	clearError();
	clearSessionData();
	codeError.value = undefined;
});

onUnmounted(() => {
	stopTimer();
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
	transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.fade-enter-from,
.fade-leave-to {
	opacity: 0;
}
</style>
