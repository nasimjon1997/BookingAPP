<template>
    <!-- Main Container with Beautiful Animated Background -->
    <div class="min-h-screen relative overflow-hidden particles-container animated-bg">

        <!-- Animated Particles -->
        <div class="particles">
            <div v-for="i in 30" :key="i" class="particle" :style="getParticleStyle(i)"></div>
        </div>
        <a
            href="/admin/dashboard"
            class="fixed top-6 right-6 bg-white/90 backdrop-blur-sm rounded-full p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110 z-50"
        >
            <div class="flex items-center space-x-2">
                <span class="text-2xl">⚙️</span>
                <span class="font-semibold text-gray-800 hidden sm:block">Админ-панель</span>
            </div>
        </a>
        <!-- Content Overlay -->
        <div class="absolute inset-0 bg-black/10 backdrop-blur-sm"></div>

        <!-- Centered Content -->
        <div class="container mx-auto px-4 py-8 relative z-10">

            <!-- Main Header -->
            <div class="text-center mb-16">
                <div class="inline-block mb-6 float-animation">
                    <div class="glass-morph p-8 inline-block">
                        <h1 class="text-5xl md:text-7xl font-black text-white mb-4">
                            🚀 ЭКСТРИМ ПРО
                        </h1>
                        <p class="text-xl text-white/80 font-light">
                            Бронирование экстремальных приключений
                        </p>
                    </div>
                </div>
            </div>

            <!-- Services Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-20">
                <div
                    v-for="(group, categoryName) in services"
                    :key="categoryName"
                    class="glass-morph p-8"
                >
                    <!-- Category Header -->
                    <div class="text-center mb-8">
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 flex items-center justify-center">
                            <span class="gradient-button mr-4 p-3 rounded-full text-sm">
                                {{ getCategoryIcon(categoryName) }}
                            </span>
                            {{ categoryName }}
                        </h2>
                        <div class="h-1 w-20 mx-auto bg-gradient-to-r from-cyan-400 to-purple-500 rounded-full"></div>
                    </div>

                    <!-- Services -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div
                            v-for="service in group"
                            :key="service.id"
                            @click="selectService(service)"
                            class="service-card neumorphic-card cursor-pointer group"
                        >
                            <!-- Service Image -->
                            <div class="relative h-48 overflow-hidden rounded-t-2xl">
                                <img
                                    :src="getServiceImage(service.name)"
                                    :alt="service.name"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                />
                                <!-- Overlay -->
                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="gradient-button text-lg">
                                        🚀 Выбрать
                                    </span>
                                </div>
                                <!-- Duration Badge -->
                                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm rounded-full px-3 py-1">
                                    <span class="font-bold text-gray-800">{{ service.duration_minutes }} мин</span>
                                </div>
                            </div>

                            <!-- Service Info -->
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ service.name }}</h3>
                                <div class="flex items-center justify-between">
                                    <span class="text-green-600 font-semibold text-lg">
                                        {{ service.price || '1500' }} ₽
                                    </span>
                                    <span class="text-blue-600 text-sm bg-blue-100 px-3 py-1 rounded-full">
                                        ⭐ Популярно
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Steps -->
            <div class="max-w-4xl mx-auto space-y-8">

                <!-- Step 1: Calendar -->
                <transition name="fade-scale">
                    <div v-if="selectedService" class="glass-morph p-8">
                        <div class="flex items-center mb-6">
                            <div class="gradient-button mr-4 text-2xl">📅</div>
                            <h3 class="text-2xl md:text-3xl font-bold text-white">
                                Выберите день для <span class="text-yellow-300">{{ selectedService.name }}</span>
                            </h3>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-7 gap-4">
                            <button
                                v-for="day in weekDays"
                                :key="day.date"
                                @click="selectDay(day.date)"
                                :class="[
                                    day.isSunday || day.isPast
                                        ? 'bg-gray-400/30 cursor-not-allowed'
                                        : 'neumorphic-card hover:scale-105 cursor-pointer bg-white/90'
                                ]"
                                class="p-4 text-center transition-all duration-300 rounded-2xl"
                                :disabled="day.isSunday || day.isPast"
                            >
                                <div class="text-sm font-medium opacity-80" :class="day.isSunday || day.isPast ? 'text-gray-500' : 'text-gray-700'">
                                    {{ day.label }}
                                </div>
                                <div class="text-2xl font-bold my-2" :class="day.isSunday || day.isPast ? 'text-gray-500' : 'text-gray-800'">
                                    {{ day.dayNum }}
                                </div>
                                <div class="text-xs opacity-60" :class="day.isSunday || day.isPast ? 'text-gray-500' : 'text-gray-600'">
                                    {{ day.month }}
                                </div>
                            </button>
                        </div>
                    </div>
                </transition>

                <!-- Step 2: Time Slots -->
                <transition name="fade-scale">
                    <div v-if="selectedDay" class="glass-morph p-8">
                        <div class="flex items-center mb-6">
                            <div class="gradient-button mr-4 text-2xl">⏰</div>
                            <h3 class="text-2xl md:text-3xl font-bold text-white">
                                Слоты на <span class="text-green-300">{{ formatDate(selectedDay) }}</span>
                            </h3>
                        </div>

                        <div v-if="isLoadingSlots" class="flex justify-center py-12">
                            <div class="quantum-loader"></div>
                        </div>

                        <div v-else-if="slots.length === 0" class="text-center py-12">
                            <div class="text-6xl mb-4">😔</div>
                            <p class="text-xl text-white/80 mb-2">Нет доступных слотов</p>
                            <p class="text-white/60">Попробуйте выбрать другой день</p>
                        </div>

                        <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                            <button
                                v-for="slot in slots"
                                :key="slot"
                                @click="selectSlot(slot)"
                                class="neumorphic-button py-4 text-gray-800 font-semibold text-lg transition-all duration-300 hover:scale-110 hover:bg-white"
                            >
                                {{ slot }}
                            </button>
                        </div>
                    </div>
                </transition>

                <!-- Step 3: Booking Form -->
                <transition name="fade-scale">
                    <div v-if="selectedSlot" class="glass-morph p-8">
                        <div class="flex items-center mb-6">
                            <div class="gradient-button mr-4 text-2xl">📝</div>
                            <h3 class="text-2xl md:text-3xl font-bold text-white">
                                Завершение бронирования
                            </h3>
                        </div>

                        <form @submit.prevent="submitBooking" class="space-y-6">
                            <!-- Name Field -->
                            <div class="relative">
                                <input
                                    v-model="form.name"
                                    placeholder=" "
                                    class="modern-input w-full"
                                    required
                                    :class="{ 'border-red-500': errors.name }"
                                >
                                <label class="modern-label">Ваше имя</label>
                                <p v-if="errors.name" class="text-red-400 text-sm mt-2">{{ errors.name }}</p>
                            </div>

                            <!-- Phone Field with Mask -->
                            <div class="relative">
                                <input
                                    v-model="form.phone"
                                    @input="formatPhone"
                                    @blur="validatePhone"
                                    placeholder="+7 ___ ___-__-__"
                                    class="modern-input w-full"
                                    type="tel"
                                    required
                                    :class="{ 'border-red-500': errors.phone }"
                                >
                                <label class="modern-label">Телефон</label>
                                <p v-if="errors.phone" class="text-red-400 text-sm mt-2">{{ errors.phone }}</p>
                            </div>

                            <!-- Booking Summary -->
                            <div class="neumorphic-card p-6 mb-6 bg-white/90">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Детали брони:</h4>
                                <div class="space-y-2 text-gray-700">
                                    <div class="flex justify-between">
                                        <span>Услуга:</span>
                                        <span class="font-semibold">{{ selectedService.name }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Дата:</span>
                                        <span class="font-semibold">{{ formatDate(selectedDay) }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Время:</span>
                                        <span class="font-semibold">{{ selectedSlot }}</span>
                                    </div>
                                    <div class="flex justify-between text-lg font-bold mt-4 pt-4 border-t border-gray-300">
                                        <span>Итого:</span>
                                        <span class="text-green-600">{{ selectedService.price || '1500' }} ₽</span>
                                    </div>
                                </div>
                            </div>

                            <button
                                type="submit"
                                :disabled="isLoadingBooking || hasErrors"
                                class="gradient-button w-full text-lg py-5 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                    <span v-if="isLoadingBooking">
                        <div class="inline-block w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></div>
                        Обработка...
                    </span>
                                <span v-else>
                        💳 Забронировать за {{ selectedService.price || '1500' }} ₽
                    </span>
                            </button>
                        </form>

                        <p v-if="error" class="text-red-400 text-center mt-4 font-medium text-lg">{{ error }}</p>
                    </div>
                </transition>
            </div>
        </div>

        <!-- Success Modal -->
        <div v-if="showModal" class="fixed inset-0 flex items-center justify-center z-50 p-4 bg-black/60 backdrop-blur-sm">
            <div class="glass-morph p-12 rounded-3xl max-w-md w-full text-center animate-flip-in">
                <div class="w-24 h-24 bg-gradient-to-r from-green-400 to-cyan-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h2 class="text-4xl font-black text-white mb-4">🎉 УСПЕХ!</h2>
                <p class="text-white/80 text-lg mb-2">Бронь подтверждена!</p>
                <p class="text-yellow-300 font-semibold mb-6">
                    {{ formatDate(selectedDay) }} в {{ selectedSlot }}
                </p>
                <button @click="closeModal" class="gradient-button w-full text-lg py-4">
                    👍 Отлично!
                </button>
            </div>
        </div>

        <!-- Error Modal -->
        <div v-if="showErrorModal" class="fixed inset-0 flex items-center justify-center z-50 p-4 bg-black/60 backdrop-blur-sm">
            <div class="glass-morph p-12 rounded-3xl max-w-md w-full text-center">
                <div class="w-24 h-24 bg-gradient-to-r from-red-400 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <h2 class="text-4xl font-black text-red-300 mb-4">ОШИБКА</h2>
                <p class="text-white/80 text-lg mb-6">{{ error }}</p>
                <button @click="showErrorModal = false" class="gradient-button w-full bg-gradient-to-r from-red-500 to-pink-500 text-lg py-4">
                    Попробовать снова
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { ref, computed, reactive, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { format } from 'date-fns';
import { ru } from 'date-fns/locale';

const props = usePage().props;
const services = ref(props.services);

const selectedService = ref(null);
const selectedDay = ref(null);
const selectedSlot = ref(null);
const slots = ref([]);
const showModal = ref(false);
const showErrorModal = ref(false);
const isLoadingSlots = ref(false);
const isLoadingBooking = ref(false);
const error = ref('');
const form = reactive({
    name: '',
    phone: '',
    service_id: null,
    start_time: null
});
const errors = reactive({
    name: '',
    phone: ''
});
const hasErrors = computed(() => {
    return !!errors.name || !!errors.phone || !form.name || !form.phone;
});
const formatPhone = (event) => {
    let value = event.target.value.replace(/\D/g, '');

    // Если начинаем с 7 или 8, заменяем на +7
    if (value.startsWith('7') || value.startsWith('8')) {
        value = '7' + value.substring(1);
    }

    // Ограничиваем длину (10 цифр после +7)
    if (value.length > 11) {
        value = value.substring(0, 11);
    }

    // Форматируем в нужный вид
    let formattedValue = '';
    if (value.length > 0) {
        formattedValue = '+7';
        if (value.length > 1) {
            formattedValue += ' ' + value.substring(1, 4);
        }
        if (value.length > 4) {
            formattedValue += ' ' + value.substring(4, 7);
        }
        if (value.length > 7) {
            formattedValue += '-' + value.substring(7, 9);
        }
        if (value.length > 9) {
            formattedValue += '-' + value.substring(9, 11);
        }
    }

    form.phone = formattedValue;
    validatePhone();
};
const validatePhone = () => {
    const phoneRegex = /^\+7\s\d{3}\s\d{3}-\d{2}-\d{2}$/;

    if (!form.phone) {
        errors.phone = 'Телефон обязателен для заполнения';
    } else if (!phoneRegex.test(form.phone)) {
        errors.phone = 'Телефон должен быть в формате: +7 999 123-45-67';
    } else {
        errors.phone = '';
    }
};
const validateName = () => {
    if (!form.name) {
        errors.name = 'Имя обязательно для заполнения';
    } else if (form.name.length < 2) {
        errors.name = 'Имя должно содержать минимум 2 символа';
    } else {
        errors.name = '';
    }
};
watch(() => form.name, validateName);
const weekDays = computed(() => {
    const today = new Date();
    const days = [];
    for (let i = 0; i < 7; i++) {
        const day = new Date(today);
        day.setDate(today.getDate() + i);
        const dateStr = day.toISOString().split('T')[0];
        days.push({
            label: day.toLocaleDateString('ru-RU', { weekday: 'short' }),
            dayNum: day.getDate(),
            month: day.toLocaleDateString('ru-RU', { month: 'short' }),
            date: dateStr,
            isSunday: day.getDay() === 0,
            isPast: i === 0 ? day < new Date() : day < new Date().setHours(0,0,0,0),
        });
    }
    return days;
});

// Methods
const getCategoryIcon = (category) => {
    const icons = {
        '🚀 Квадроциклы': '🏍️',
        '🏍️ Эндуро': '⚡',
        'default': '🎯'
    };
    return icons[category] || icons.default;
};

const getServiceImage = (name) => {
    const images = {
        'квадроцикл': '/images/quad.png',
        'эндуро': '/images/enduro.png',
        'default': '/images/default.png'
    };

    if (name.toLowerCase().includes('квадроцикл')) return images.квадроцикл;
    if (name.toLowerCase().includes('эндуро')) return images.эндуро;
    return images.default;
};

const getParticleStyle = (index) => {
    const size = Math.random() * 6 + 2;
    return {
        width: `${size}px`,
        height: `${size}px`,
        left: `${Math.random() * 100}%`,
        top: `${Math.random() * 100}%`,
        animationDelay: `${Math.random() * 15}s`,
        animationDuration: `${Math.random() * 10 + 10}s`
    };
};

const formatDate = (dateStr) => {
    try {
        return format(new Date(dateStr), 'dd MMMM yyyy', {locale: ru});
    } catch {
        return dateStr;
    }
};

function selectService(service) {
    selectedService.value = service;
    selectedDay.value = null;
    selectedSlot.value = null;
    slots.value = [];
    error.value = '';
}

async function selectDay(date) {
    if (!selectedService.value) return;

    selectedDay.value = date;
    selectedSlot.value = null;
    isLoadingSlots.value = true;
    error.value = '';

    try {
        const response = await axios.get('/slots', {
            params: {
                service_id: selectedService.value.id,
                date: date
            }
        });

        slots.value = response.data.slots;

    } catch (e) {
        error.value = 'Ошибка загрузки слотов';
        showErrorModal.value = true;
    } finally {
        isLoadingSlots.value = false;
    }
}


function selectSlot(slot) {
    selectedSlot.value = slot;
    form.service_id = selectedService.value.id;
    form.start_time = `${selectedDay.value} ${slot}:00`;
}

async function submitBooking() {
    // Валидируем поля перед отправкой
    validateName();
    validatePhone();

    if (errors.name || errors.phone) {
        error.value = 'Пожалуйста, исправьте ошибки в форме';
        return;
    }

    if (!form.name || !form.phone) {
        error.value = 'Заполните все поля';
        return;
    }

    isLoadingBooking.value = true;
    error.value = '';

    try {
        const response = await axios.post('/book', form);

        if (response.data.success) {
            showModal.value = true;
        } else {
            throw new Error(response.data.error);
        }

    } catch (e) {
        // Обрабатываем ошибки валидации с сервера
        if (e.response?.data?.errors) {
            const serverErrors = e.response.data.errors;
            if (serverErrors.name) {
                errors.name = Array.isArray(serverErrors.name) ? serverErrors.name[0] : serverErrors.name;
            }
            if (serverErrors.phone) {
                errors.phone = Array.isArray(serverErrors.phone) ? serverErrors.phone[0] : serverErrors.phone;
            }
            error.value = 'Пожалуйста, исправьте ошибки в форме';
        } else {
            error.value = e.response?.data?.error || e.message || 'Ошибка бронирования';
            showErrorModal.value = true;
        }
    } finally {
        isLoadingBooking.value = false;
    }
}

function closeModal() {
    showModal.value = false;
    setTimeout(() => {
        selectedService.value = null;
        selectedDay.value = null;
        selectedSlot.value = null;
        slots.value = [];
        form.name = '';
        form.phone = '';
        form.service_id = null;
        form.start_time = null;
        // Очищаем ошибки
        errors.name = '';
        errors.phone = '';
    }, 500);
}
</script>

<style scoped>
/* Стили для ошибок */
.border-red-500 {
    border-color: #ef4444 !important;
}

/* Улучшаем внешний вид placeholder для телефона */
.modern-input::placeholder {
    color: rgba(255, 255, 255, 0.6);
    opacity: 1;
}

/* Анимации */
.fade-scale-enter-active {
    transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.fade-scale-leave-active {
    transition: all 0.4s cubic-bezier(0.36, 0, 0.66, -0.56);
}

.fade-scale-enter-from {
    transform: scale(0.8) translateY(30px);
    opacity: 0;
}

.fade-scale-leave-to {
    transform: scale(0.8) translateY(-30px);
    opacity: 0;
}
.fade-scale-enter-active {
    transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.fade-scale-leave-active {
    transition: all 0.4s cubic-bezier(0.36, 0, 0.66, -0.56);
}

.fade-scale-enter-from {
    transform: scale(0.8) translateY(30px);
    opacity: 0;
}

.fade-scale-leave-to {
    transform: scale(0.8) translateY(-30px);
    opacity: 0;
}

.animate-flip-in {
    animation: flip-in 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes flip-in {
    0% {
        transform: perspective(1000px) rotateX(90deg) scale(0.8);
        opacity: 0;
    }
    100% {
        transform: perspective(1000px) rotateX(0) scale(1);
        opacity: 1;
    }
}
</style>
