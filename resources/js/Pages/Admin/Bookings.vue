<template>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 p-6">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">📋 Управление бронированиями</h1>
            <nav class="mt-4 flex space-x-4 flex-wrap gap-2">
                <a href="/admin/dashboard" class="text-gray-600 hover:text-blue-600 hover:border-b-2 hover:border-blue-600 pb-1">Дашборд</a>
                <a href="/admin/bookings" class="text-blue-600 font-medium border-b-2 border-blue-600 pb-1">Бронирования</a>
                <a href="/admin/calendar" class="text-gray-600 hover:text-blue-600 hover:border-b-2 hover:border-blue-600 pb-1">Календарь</a>
                <a href="/" class="text-gray-600 hover:text-blue-600 hover:border-b-2 hover:border-blue-600 pb-1">← На сайт</a>
            </nav>
        </div>

        <!-- Bookings Table -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">
                    Все бронирования ({{ bookings.total }})
                </h2>
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-500">
                        Страница {{ bookings.current_page }} из {{ bookings.last_page }}
                    </span>
                    <button @click="refreshData"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        🔄 Обновить
                    </button>
                </div>
            </div>

            <div v-if="bookings.data.length === 0" class="p-12 text-center">
                <div class="text-gray-400 text-6xl mb-4">📭</div>
                <p class="text-gray-500 text-lg mb-2">Бронирования не найдены</p>
                <p class="text-gray-400 text-sm">Здесь появятся бронирования, когда клиенты начнут их создавать</p>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Клиент</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Услуга</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Дата/Время</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Статус</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Действия</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="booking in bookings.data" :key="booking.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">#{{ booking.id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ booking.name }}</div>
                            <div class="text-sm text-gray-500">{{ booking.phone }}</div>
                            <div v-if="booking.admin_notes" class="text-xs text-blue-600 mt-1">
                                📝 {{ booking.admin_notes }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ booking.service.name }}</div>
                            <div class="text-sm text-gray-500">
                                {{ booking.service.duration_minutes }} мин • {{ booking.service.price }} ₽
                            </div>
                            <div class="text-xs text-gray-400 mt-1">
                                {{ booking.service.category }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ formatDate(booking.start_time) }}</div>
                            <div class="text-sm text-gray-500">{{ formatTime(booking.start_time) }}</div>
                            <div class="text-xs text-gray-400">
                                {{ formatDuration(booking.start_time, booking.end_time) }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="statusBadgeClass(booking.status)"
                                      class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full">
                                    {{ statusText(booking.status) }}
                                </span>
                            <div v-if="booking.cancellation_reason" class="text-xs text-red-600 mt-1">
                                ❌ {{ booking.cancellation_reason }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <button @click="openEditModal(booking)"
                                    class="text-blue-600 hover:text-blue-900 transition-colors p-2 rounded-lg hover:bg-blue-50"
                                    title="Редактировать">
                                ✏️
                            </button>
                            <button @click="openDeleteModal(booking)"
                                    class="text-red-600 hover:text-red-900 transition-colors p-2 rounded-lg hover:bg-red-50"
                                    title="Удалить">
                                🗑️
                            </button>
                            <button @click="openDetailsModal(booking)"
                                    class="text-green-600 hover:text-green-900 transition-colors p-2 rounded-lg hover:bg-green-50"
                                    title="Детали">
                                👁️
                            </button>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="bookings.data.length > 0" class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                    <div class="text-sm text-gray-700">
                        Показано с {{ bookings.from }} по {{ bookings.to }} из {{ bookings.total }} записей
                    </div>
                    <div class="flex space-x-1">
                        <!-- First Page -->
                        <a v-if="bookings.current_page > 1"
                           :href="bookings.first_page_url"
                           class="px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors">
                            « Первая
                        </a>

                        <!-- Previous Page -->
                        <a v-if="bookings.prev_page_url"
                           :href="bookings.prev_page_url"
                           class="px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors">
                            ‹ Назад
                        </a>

                        <!-- Page Numbers -->
                        <template v-for="(link, index) in bookings.links" :key="index">
                            <a v-if="link.url && !link.active && Math.abs(link.label - bookings.current_page) <= 2"
                               :href="link.url"
                               class="px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors hidden sm:block">
                                {{ link.label }}
                            </a>
                            <span v-else-if="link.active"
                                  class="px-3 py-2 rounded border border-blue-600 bg-blue-600 text-white font-medium">
                                {{ link.label }}
                            </span>
                        </template>

                        <!-- Next Page -->
                        <a v-if="bookings.next_page_url"
                           :href="bookings.next_page_url"
                           class="px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors">
                            Вперёд ›
                        </a>

                        <!-- Last Page -->
                        <a v-if="bookings.current_page < bookings.last_page"
                           :href="bookings.last_page_url"
                           class="px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors">
                            Последняя »
                        </a>
                    </div>
                </div>

                <!-- Mobile Pagination Info -->
                <div class="sm:hidden text-center mt-4 text-sm text-gray-600">
                    Страница {{ bookings.current_page }} из {{ bookings.last_page }}
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div v-if="showEditModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-100">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900">✏️ Редактирование бронирования</h3>
                        <button @click="closeEditModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">ID бронирования</label>
                        <input type="text" :value="`#${selectedBooking?.id}`" readonly
                               class="w-full bg-gray-100 border border-gray-300 rounded-lg px-3 py-2 text-gray-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Имя клиента</label>
                        <input type="text" v-model="editForm.name"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Телефон</label>
                        <input type="tel" v-model="editForm.phone"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Статус</label>
                        <select v-model="editForm.status"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="pending">⏳ Ожидает</option>
                            <option value="confirmed">✅ Подтверждено</option>
                            <option value="cancelled">❌ Отменено</option>
                            <option value="completed">🏁 Завершено</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Заметки администратора</label>
                        <textarea v-model="editForm.admin_notes" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Дополнительная информация..."></textarea>
                    </div>
                </div>

                <div class="p-6 border-t border-gray-200 flex justify-end space-x-3">
                    <button @click="closeEditModal"
                            class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium transition-colors">
                        Отмена
                    </button>
                    <button @click="saveEdit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        💾 Сохранить
                    </button>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-100">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-red-600">🗑️ Удаление бронирования</h3>
                        <button @click="closeDeleteModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-center mb-4">
                        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                            <span class="text-2xl">⚠️</span>
                        </div>
                    </div>

                    <p class="text-center text-gray-700 mb-2">
                        Вы уверены, что хотите удалить бронирование?
                    </p>

                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                        <p class="text-sm font-medium text-gray-900">ID: #{{ selectedBooking?.id }}</p>
                        <p class="text-sm text-gray-600">Клиент: {{ selectedBooking?.name }}</p>
                        <p class="text-sm text-gray-600">Услуга: {{ selectedBooking?.service?.name }}</p>
                        <p class="text-sm text-gray-600">Дата: {{ selectedBooking ? formatDate(selectedBooking.start_time) : '' }}</p>
                    </div>

                    <p class="text-xs text-red-600 text-center">
                        Это действие нельзя отменить!
                    </p>
                </div>

                <div class="p-6 border-t border-gray-200 flex justify-end space-x-3">
                    <button @click="closeDeleteModal"
                            class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium transition-colors">
                        Отмена
                    </button>
                    <button @click="confirmDelete"
                            class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                        🗑️ Удалить
                    </button>
                </div>
            </div>
        </div>

        <!-- Details Modal -->
        <div v-if="showDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full transform transition-all duration-300 scale-100 max-h-[90vh] overflow-y-auto">
                <div class="p-6 border-b border-gray-200 sticky top-0 bg-white">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900">👁️ Детали бронирования</h3>
                        <button @click="closeDetailsModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Клиент -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">👤 Информация о клиенте</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Имя:</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ selectedBooking?.name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Телефон:</label>
                                    <p class="text-lg text-gray-900">{{ selectedBooking?.phone }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Услуга -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">🏍️ Информация об услуге</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Услуга:</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ selectedBooking?.service?.name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Категория:</label>
                                    <p class="text-lg text-gray-900">{{ selectedBooking?.service?.category }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Длительность:</label>
                                    <p class="text-lg text-gray-900">{{ selectedBooking?.service?.duration_minutes }} минут</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Стоимость:</label>
                                    <p class="text-lg font-semibold text-green-600">{{ selectedBooking?.service?.price }} ₽</p>
                                </div>
                            </div>
                        </div>

                        <!-- Время -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">⏰ Время бронирования</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Дата:</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ selectedBooking ? formatDate(selectedBooking.start_time) : '' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Время начала:</label>
                                    <p class="text-lg text-gray-900">{{ selectedBooking ? formatTime(selectedBooking.start_time) : '' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Время окончания:</label>
                                    <p class="text-lg text-gray-900">{{ selectedBooking ? formatTime(selectedBooking.end_time) : '' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Общая длительность:</label>
                                    <p class="text-lg text-gray-900">{{ selectedBooking ? formatDuration(selectedBooking.start_time, selectedBooking.end_time) : '' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Статус и заметки -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">📊 Статус и заметки</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-600">Статус:</label>
                                    <span :class="selectedBooking ? statusBadgeClass(selectedBooking.status) : ''"
                                          class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full">
                                        {{ selectedBooking ? statusText(selectedBooking.status) : '' }}
                                    </span>
                                </div>
                                <div v-if="selectedBooking?.cancellation_reason">
                                    <label class="text-sm font-medium text-red-600">Причина отмены:</label>
                                    <p class="text-sm text-red-600 mt-1">{{ selectedBooking.cancellation_reason }}</p>
                                </div>
                                <div v-if="selectedBooking?.admin_notes">
                                    <label class="text-sm font-medium text-blue-600">Заметки администратора:</label>
                                    <p class="text-sm text-blue-600 mt-1">{{ selectedBooking.admin_notes }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-600">ID бронирования:</label>
                                    <p class="text-sm font-mono text-gray-500">#{{ selectedBooking?.id }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-gray-200 flex justify-end">
                    <button @click="closeDetailsModal"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        Закрыть
                    </button>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                <span class="text-gray-700">Загрузка...</span>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        bookings: Object
    },
    data() {
        return {
            loading: false,
            // Modal states
            showEditModal: false,
            showDeleteModal: false,
            showDetailsModal: false,
            selectedBooking: null,
            editForm: {
                name: '',
                phone: '',
                status: '',
                admin_notes: ''
            }
        }
    },
    methods: {
        refreshData() {
            this.loading = true;
            window.location.reload();
        },

        // Modal methods
        openEditModal(booking) {
            this.selectedBooking = booking;
            this.editForm = {
                name: booking.name,
                phone: booking.phone,
                status: booking.status,
                admin_notes: booking.admin_notes || ''
            };
            this.showEditModal = true;
        },

        openDeleteModal(booking) {
            this.selectedBooking = booking;
            this.showDeleteModal = true;
        },

        openDetailsModal(booking) {
            this.selectedBooking = booking;
            this.showDetailsModal = true;
        },

        closeEditModal() {
            this.showEditModal = false;
            this.selectedBooking = null;
            this.editForm = {
                name: '',
                phone: '',
                status: '',
                admin_notes: ''
            };
        },

        closeDeleteModal() {
            this.showDeleteModal = false;
            this.selectedBooking = null;
        },

        closeDetailsModal() {
            this.showDetailsModal = false;
            this.selectedBooking = null;
        },

        saveEdit() {
            if (this.selectedBooking) {
                this.loading = true;
                setTimeout(() => {
                    alert(`Бронирование #${this.selectedBooking.id} обновлено!`);
                    this.closeEditModal();
                    this.refreshData();
                }, 1000);
            }
        },

        confirmDelete() {
            if (this.selectedBooking) {
                this.loading = true;
                setTimeout(() => {
                    alert(`Бронирование #${this.selectedBooking.id} удалено!`);
                    this.closeDeleteModal();
                    this.refreshData();
                }, 1000);
            }
        },

        formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('ru-RU', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        },

        formatTime(dateString) {
            return new Date(dateString).toLocaleTimeString('ru-RU', {
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        formatDuration(start, end) {
            const startTime = new Date(start);
            const endTime = new Date(end);
            const duration = (endTime - startTime) / (1000 * 60);
            return `${duration} мин`;
        },

        statusBadgeClass(status) {
            const classes = {
                'pending': 'bg-yellow-100 text-yellow-800 border border-yellow-200',
                'confirmed': 'bg-green-100 text-green-800 border border-green-200',
                'cancelled': 'bg-red-100 text-red-800 border border-red-200',
                'completed': 'bg-gray-100 text-gray-800 border border-gray-200'
            };
            return classes[status] || 'bg-gray-100 text-gray-800';
        },

        statusText(status) {
            const texts = {
                'pending': '⏳ Ожидает',
                'confirmed': '✅ Подтверждено',
                'cancelled': '❌ Отменено',
                'completed': '🏁 Завершено'
            };
            return texts[status] || status;
        }
    }
}
</script>
