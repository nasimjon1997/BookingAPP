<template>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Бронирование услуг</h1>
            <p>Выберите услугу и удобное время для записи</p>
        </div>

        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="step" :class="{ active: selectedServiceId, completed: selectedServiceId }">
                <div class="step-number">1</div>
                <div class="step-label">Услуга</div>
            </div>
            <div class="step-connector" :class="{ active: selectedServiceId }"></div>
            <div class="step" :class="{
                active: selectedDurationId,
                completed: selectedDurationId,
                available: selectedServiceId
            }">
                <div class="step-number">2</div>
                <div class="step-label">Время</div>
            </div>
            <div class="step-connector" :class="{ active: selectedSlot }"></div>
            <div class="step" :class="{
                active: selectedSlot,
                completed: selectedSlot,
                available: selectedDurationId
            }">
                <div class="step-number">3</div>
                <div class="step-label">Данные</div>
            </div>
        </div>

        <!-- Service Selection -->
        <div class="section">
            <h2>📊 Выберите услугу</h2>
            <select v-model="selectedServiceId" @change="loadDurations" class="form-select">
                <option value="" disabled>Выберите услугу</option>
                <option v-for="service in services" :key="service.id" :value="service.id">
                    {{ service.name }}
                </option>
            </select>
        </div>

        <!-- Duration Selection -->
        <div v-if="durations.length" class="section">
            <h2>⏱️ Выберите длительность</h2>
            <div class="duration-grid">
                <button
                        v-for="duration in durations"
                        :key="duration.id"
                        @click="selectDuration(duration.id)"
                        :class="['duration-btn', { active: selectedDurationId === duration.id }]"
                >
                    <div class="duration-time">{{ duration.minutes }} минут</div>
                    <div class="duration-note">+ 30 минут подготовка</div>
                </button>
            </div>
        </div>

        <!-- Calendar -->
        <div v-if="selectedDurationId" class="section">
            <h2>📅 Выберите день</h2>
            <div class="calendar-grid">
                <button
                        v-for="day in weekDays"
                        :key="day.date"
                        @click="selectDate(day.date)"
                        :class="['day-btn', {
                        active: selectedDate === day.date,
                        disabled: day.isSunday
                    }]"
                        :disabled="day.isSunday"
                >
                    <div class="day-weekday">{{ day.weekday }}</div>
                    <div class="day-number">{{ day.day }}</div>
                    <div class="day-month">{{ day.month }}</div>
                </button>
            </div>
        </div>

        <!-- Time Slots -->
        <div v-if="selectedDate && !loadingSlots" class="section">
            <h2>🕐 Доступные слоты на {{ selectedDate }}</h2>
            <div v-if="slots.length" class="slots-grid">
                <button
                        v-for="slot in slots"
                        :key="slot"
                        @click="selectSlot(slot)"
                        :class="['slot-btn', { active: selectedSlot === slot }]"
                >
                    {{ slot }}
                </button>
            </div>
            <div v-else class="no-slots">
                <div>😔 Нет доступных слотов на выбранный день</div>
                <div>Попробуйте выбрать другой день</div>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loadingSlots" class="section loading">
            <div class="loading-dots">
                <div></div>
                <div></div>
                <div></div>
            </div>
            <div>Загружаем доступные слотов...</div>
        </div>

        <!-- Booking Form -->
        <div v-if="selectedSlot" class="section form-section">
            <h2>👤 Ваши данные</h2>

            <!-- Booking Summary -->
            <div class="booking-summary">
                <h3>Детали бронирования</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Услуга:</div>
                        <div class="summary-value">{{ getSelectedServiceName() }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Длительность:</div>
                        <div class="summary-value">{{ getSelectedDuration() }} мин</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Дата:</div>
                        <div class="summary-value">{{ selectedDate }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Время:</div>
                        <div class="summary-value">{{ selectedSlot }} - {{ calculateEndTime() }}</div>
                    </div>
                </div>
            </div>

            <div class="form-fields">
                <div class="form-group">
                    <label>Имя:</label>
                    <input v-model="form.name" type="text" required placeholder="Введите ваше имя" />
                    <div v-if="errors.name" class="error">{{ errors.name }}</div>
                </div>
                <div class="form-group">
                    <label>Телефон:</label>
                    <input v-model="form.phone" type="tel" required placeholder="Введите ваш телефон" />
                    <div v-if="errors.phone" class="error">{{ errors.phone }}</div>
                </div>
                <button @click="submitBooking" :disabled="loading" class="submit-btn">
                    {{ loading ? '⏳ Бронируем...' : '✅ Забронировать' }}
                </button>
            </div>
        </div>

        <!-- Success Modal -->
        <div v-if="showModal" class="modal-overlay">
            <div class="modal">
                <div class="modal-success">✅</div>
                <h2>Отлично!</h2>
                <p>Бронирование успешно создано</p>
                <div class="booking-details">
                    <div class="detail-service">{{ getSelectedServiceName() }}</div>
                    <div class="detail-time">{{ selectedDate }} в {{ selectedSlot }}</div>
                </div>
                <button @click="reset" class="modal-btn">
                    Создать новое бронирование
                </button>
            </div>
        </div>

        <!-- Debug Info -->
        <div v-if="debug" class="section debug-section">
            <h3>🐛 Отладочная информация:</h3>
            <div><strong>Selected Service ID:</strong> {{ selectedServiceId }}</div>
            <div><strong>Selected Duration ID:</strong> {{ selectedDurationId }}</div>
            <div><strong>Selected Date:</strong> {{ selectedDate }}</div>
            <div><strong>Selected Slot:</strong> {{ selectedSlot }}</div>
            <div><strong>Slots Count:</strong> {{ slots.length }}</div>
            <div><strong>API URL:</strong> {{ getApiUrl() }}</div>
        </div>
    </div>
</template>

<script>
    import { Inertia } from '@inertiajs/inertia';
    import axios from 'axios';
    import { ref, computed } from 'vue';
    import { startOfWeek, addDays, format, isSunday, addMinutes, parse } from 'date-fns';

    // Настройка axios для Laravel
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';

    export default {
        props: {
            services: Array,
        },
        setup(props) {
            const selectedServiceId = ref('');
            const durations = ref([]);
            const selectedDurationId = ref('');
            const selectedDate = ref('');
            const selectedSlot = ref('');
            const slots = ref([]);
            const showModal = ref(false);
            const loading = ref(false);
            const loadingSlots = ref(false);
            const form = ref({ name: '', phone: '' });
            const errors = ref({});
            const debug = ref(true); // Включить отладку

            const weekDays = computed(() => {
                const today = new Date();
                const start = startOfWeek(today, { weekStartsOn: 1 });
                return Array.from({ length: 7 }, (_, i) => {
                    const date = addDays(start, i);
                    return {
                        date: format(date, 'yyyy-MM-dd'),
                        weekday: format(date, 'EEE'),
                        day: format(date, 'dd'),
                        month: format(date, 'MMM'),
                        isSunday: isSunday(date),
                    };
                });
            });

            const getApiUrl = () => {
                const baseUrl = window.location.origin;
                return {
                    slots: `${baseUrl}/api/slots`,
                    book: `${baseUrl}/api/book`
                };
            };

            const loadDurations = () => {
                const service = props.services.find(s => s.id === Number(selectedServiceId.value));
                durations.value = service ? service.durations : [];
                // resetDateAndSlots();
            };

            const selectDuration = (durationId) => {
                selectedDurationId.value = durationId;
                // resetDateAndSlots();
            };

            const resetDateAndSlots = () => {
                selectedDate.value = '';
                slots.value = [];
                selectedSlot.value = '';
                errors.value = {};
            };

            const selectDate = async (date) => {
                selectedDate.value = date;
                selectedSlot.value = '';
                loadingSlots.value = true;
                slots.value = [];

                try {
                    console.log('Fetching slots for:', {
                        service_duration_id: selectedDurationId.value,
                        date: date
                    });

                    const apiUrl = getApiUrl().slots;
                    console.log('API URL:', apiUrl);

                    const response = await axios.get(apiUrl, {
                        params: {
                            service_duration_id: selectedDurationId.value,
                            date: date,
                        },
                    });

                    console.log('API Response:', response);
                    console.log('Response data:', response.data);

                    if (response.data && Array.isArray(response.data.slots)) {
                        slots.value = response.data.slots;
                    } else {
                        console.error('Invalid response format:', response.data);
                        slots.value = [];
                    }
                } catch (error) {
                    console.error('Error fetching slots:', error);
                    console.error('Error response:', error.response);
                    console.error('Error data:', error.response?.data);

                    slots.value = [];

                    if (error.response?.status === 404) {
                        alert('API endpoint not found. Check your routes.');
                    } else if (error.response?.status === 500) {
                        alert('Server error. Check your controller.');
                    } else {
                        alert('Ошибка при загрузке слотов: ' + (error.message || 'Unknown error'));
                    }
                } finally {
                    loadingSlots.value = false;
                }
            };

            const selectSlot = (slot) => {
                selectedSlot.value = slot;
                errors.value = {};
            };

            const getSelectedServiceName = () => {
                if (!selectedServiceId.value) return '';
                const service = props.services.find(s => s.id === Number(selectedServiceId.value));
                return service ? service.name : '';
            };

            const getSelectedDuration = () => {
                if (!selectedDurationId.value) return 0;
                const duration = durations.value.find(d => d.id === Number(selectedDurationId.value));
                return duration ? duration.minutes : 0;
            };

            const calculateEndTime = () => {
                if (!selectedSlot.value || !selectedDurationId.value) return '';

                const duration = getSelectedDuration();
                const totalDuration = duration + 30;

                try {
                    const startTime = parse(selectedSlot.value, 'HH:mm', new Date());
                    const endTime = addMinutes(startTime, totalDuration);
                    return format(endTime, 'HH:mm');
                } catch (error) {
                    return '';
                }
            };

            const submitBooking = async () => {
                errors.value = {};
                let hasErrors = false;

                if (!form.value.name || !form.value.name.trim()) {
                    errors.value.name = 'Введите имя';
                    hasErrors = true;
                }

                if (!form.value.phone || !form.value.phone.trim()) {
                    errors.value.phone = 'Введите телефон';
                    hasErrors = true;
                }

                if (hasErrors) return;

                loading.value = true;

                try {
                    console.log('Submitting booking:', {
                        service_duration_id: selectedDurationId.value,
                        date: selectedDate.value,
                        start_time: selectedSlot.value,
                        name: form.value.name,
                        phone: form.value.phone
                    });

                    const apiUrl = getApiUrl().book;
                    console.log('Booking API URL:', apiUrl);

                    const response = await axios.post(apiUrl, {
                        service_duration_id: selectedDurationId.value,
                        date: selectedDate.value,
                        start_time: selectedSlot.value,
                        name: form.value.name.trim(),
                        phone: form.value.phone.trim(),
                    });

                    console.log('Booking response:', response);

                    if (response.data && response.data.message) {
                        showModal.value = true;
                    } else {
                        alert('Неизвестный ответ от сервера');
                    }
                } catch (error) {
                    console.error('Booking error:', error);
                    console.error('Error response:', error.response);
                    console.error('Error data:', error.response?.data);

                    let message = 'Произошла ошибка при бронировании';

                    if (error.response?.data?.error) {
                        message = error.response.data.error;
                    } else if (error.response?.data?.message) {
                        message = error.response.data.message;
                    } else if (error.response?.status === 422) {
                        message = 'Ошибка валидации данных';
                    } else if (error.response?.status === 404) {
                        message = 'API endpoint не найден';
                    } else if (error.response?.status === 500) {
                        message = 'Ошибка сервера';
                    }

                    alert(message);
                } finally {
                    loading.value = false;
                }
            };

            const reset = () => {
                showModal.value = false;
                selectedServiceId.value = '';
                durations.value = [];
                selectedDurationId.value = '';
                selectedDate.value = '';
                slots.value = [];
                selectedSlot.value = '';
                form.value = { name: '', phone: '' };
                errors.value = {};
            };

            return {
                selectedServiceId,
                durations,
                selectedDurationId,
                selectedDate,
                selectedSlot,
                slots,
                showModal,
                loading,
                loadingSlots,
                form,
                errors,
                debug,
                weekDays,
                getApiUrl,
                loadDurations,
                selectDuration,
                resetDateAndSlots,
                selectDate,
                selectSlot,
                getSelectedServiceName,
                getSelectedDuration,
                calculateEndTime,
                submitBooking,
                reset,
            };
        },
    };
</script>

<style scoped>
    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    .header {
        text-align: center;
        margin-bottom: 30px;
    }

    .header h1 {
        color: #333;
        margin-bottom: 10px;
    }

    .header p {
        color: #666;
    }

    /* Progress Steps */
    .progress-steps {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 40px;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .step.active .step-number {
        background: #007bff;
        color: white;
    }

    .step.completed .step-number {
        background: #28a745;
        color: white;
    }

    .step-label {
        font-size: 12px;
        color: #666;
    }

    .step-connector {
        width: 60px;
        height: 2px;
        background: #ddd;
        margin: 0 10px;
    }

    .step-connector.active {
        background: #28a745;
    }

    /* Sections */
    .section {
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .section h2 {
        margin-top: 0;
        margin-bottom: 15px;
        color: #333;
    }

    /* Form Elements */
    .form-select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
    }

    /* Duration Grid */
    .duration-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .duration-btn {
        padding: 15px;
        border: 2px solid #ddd;
        border-radius: 8px;
        background: white;
        text-align: left;
        cursor: pointer;
    }

    .duration-btn.active {
        border-color: #28a745;
        background: #f8fff9;
    }

    .duration-btn:hover {
        border-color: #007bff;
    }

    .duration-time {
        font-weight: bold;
        margin-bottom: 5px;
    }

    .duration-note {
        font-size: 12px;
        color: #666;
    }

    /* Calendar Grid */
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
    }

    .day-btn {
        padding: 10px;
        border: 2px solid #ddd;
        border-radius: 6px;
        background: white;
        text-align: center;
        cursor: pointer;
    }

    .day-btn.active {
        border-color: #007bff;
        background: #f0f8ff;
    }

    .day-btn:hover:not(.disabled) {
        border-color: #007bff;
    }

    .day-btn.disabled {
        background: #f5f5f5;
        color: #999;
        cursor: not-allowed;
    }

    .day-weekday {
        font-size: 12px;
        margin-bottom: 5px;
    }

    .day-number {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 2px;
    }

    .day-month {
        font-size: 11px;
        color: #666;
    }

    /* Slots Grid */
    .slots-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 8px;
    }

    .slot-btn {
        padding: 12px 8px;
        border: 2px solid #ddd;
        border-radius: 6px;
        background: white;
        cursor: pointer;
        font-weight: bold;
    }

    .slot-btn.active {
        border-color: #28a745;
        background: #28a745;
        color: white;
    }

    .slot-btn:hover {
        border-color: #007bff;
    }

    .no-slots {
        text-align: center;
        padding: 40px;
        color: #666;
    }

    /* Loading */
    .loading {
        text-align: center;
        padding: 40px;
    }

    .loading-dots {
        display: flex;
        justify-content: center;
        margin-bottom: 15px;
    }

    .loading-dots div {
        width: 12px;
        height: 12px;
        background: #007bff;
        border-radius: 50%;
        margin: 0 4px;
        animation: bounce 1.4s infinite ease-in-out;
    }

    .loading-dots div:nth-child(1) { animation-delay: -0.32s; }
    .loading-dots div:nth-child(2) { animation-delay: -0.16s; }

    @keyframes bounce {
        0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
        40% { transform: scale(1); opacity: 1; }
    }

    /* Form Section */
    .form-section {
        border-color: #28a745;
    }

    .booking-summary {
        background: #f8fff9;
        border: 1px solid #28a745;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .booking-summary h3 {
        margin-top: 0;
        color: #155724;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .summary-item {
        margin-bottom: 8px;
    }

    .summary-label {
        font-size: 12px;
        color: #666;
    }

    .summary-value {
        font-weight: bold;
        color: #333;
    }

    .form-fields {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }

    .form-group input {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
    }

    .form-group input:focus {
        border-color: #007bff;
        outline: none;
    }

    .error {
        color: #dc3545;
        font-size: 14px;
        margin-top: 5px;
    }

    .submit-btn {
        padding: 15px;
        background: #28a745;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
    }

    .submit-btn:hover:not(:disabled) {
        background: #218838;
    }

    .submit-btn:disabled {
        background: #6c757d;
        cursor: not-allowed;
    }

    /* Modal */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .modal {
        background: white;
        padding: 30px;
        border-radius: 8px;
        text-align: center;
        max-width: 400px;
        width: 90%;
    }

    .modal-success {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .modal h2 {
        margin-bottom: 10px;
        color: #333;
    }

    .booking-details {
        background: #f8fff9;
        border: 1px solid #28a745;
        border-radius: 6px;
        padding: 15px;
        margin: 15px 0;
    }

    .detail-service {
        font-weight: bold;
        margin-bottom: 5px;
    }

    .detail-time {
        color: #666;
        font-size: 14px;
    }

    .modal-btn {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
    }

    .modal-btn:hover {
        background: #0056b3;
    }

    /* Debug Section */
    .debug-section {
        background: #fff3cd;
        border-color: #ffeaa7;
        font-size: 12px;
    }

    .debug-section h3 {
        color: #856404;
        margin-bottom: 10px;
    }

    .debug-section div {
        margin-bottom: 5px;
        font-family: monospace;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .calendar-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .slots-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .duration-grid {
            grid-template-columns: 1fr;
        }

        .summary-grid {
            grid-template-columns: 1fr;
        }

        .progress-steps {
            flex-wrap: wrap;
            gap: 10px;
        }
    }
</style>