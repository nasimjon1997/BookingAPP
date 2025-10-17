<template>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 p-6">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">🗓️ Календарь бронирований</h1>
            <nav class="mt-4 flex space-x-4 flex-wrap gap-2">
                <a href="/admin/dashboard" class="text-gray-600 hover:text-blue-600 hover:border-b-2 hover:border-blue-600 pb-1">Дашборд</a>
                <a href="/admin/bookings" class="text-gray-600 hover:text-blue-600 hover:border-b-2 hover:border-blue-600 pb-1">Бронирования</a>
                <a href="/admin/calendar" class="text-blue-600 font-medium border-b-2 border-blue-600 pb-1">Календарь</a>
                <a href="/" class="text-gray-600 hover:text-blue-600 hover:border-b-2 hover:border-blue-600 pb-1">← На сайт</a>
            </nav>
        </div>

        <!-- Calendar Controls -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                <div class="flex items-center space-x-4">
                    <button @click="prevMonth" class="p-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors">
                        ← Предыдущий
                    </button>
                    <h2 class="text-xl font-semibold text-gray-800">{{ currentMonth }}</h2>
                    <button @click="nextMonth" class="p-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors">
                        Следующий →
                    </button>
                </div>
                <div class="flex items-center space-x-4">
                    <button @click="changeView('dayGridMonth')"
                            :class="currentView === 'dayGridMonth' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700'"
                            class="px-4 py-2 rounded-lg transition-colors">
                        Месяц
                    </button>
                    <button @click="changeView('timeGridWeek')"
                            :class="currentView === 'timeGridWeek' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700'"
                            class="px-4 py-2 rounded-lg transition-colors">
                        Неделя
                    </button>
                    <button @click="changeView('timeGridDay')"
                            :class="currentView === 'timeGridDay' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700'"
                            class="px-4 py-2 rounded-lg transition-colors">
                        День
                    </button>
                </div>
            </div>
        </div>

        <!-- Calendar -->
        <div class="bg-white rounded-lg shadow p-6">
            <FullCalendar
                ref="calendarRef"
                :options="calendarOptions"
                class="custom-calendar"
            />
        </div>

        <!-- Event Details Modal -->
        <div v-if="selectedEvent" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-900">Детали бронирования</h3>
                    <button @click="selectedEvent = null" class="text-gray-500 hover:text-gray-700">
                        ✕
                    </button>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-600">Клиент:</label>
                        <p class="text-lg font-semibold">{{ selectedEvent.extendedProps.name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Телефон:</label>
                        <p class="text-lg">{{ selectedEvent.extendedProps.phone }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Услуга:</label>
                        <p class="text-lg">{{ selectedEvent.title }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Время:</label>
                        <p class="text-lg">{{ formatEventTime(selectedEvent.start, selectedEvent.end) }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Статус:</label>
                        <span :class="statusBadgeClass(selectedEvent.extendedProps.status)"
                              class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full">
                            {{ statusText(selectedEvent.extendedProps.status) }}
                        </span>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button @click="selectedEvent = null" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                        Закрыть
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import interactionPlugin from '@fullcalendar/interaction'

export default {
    components: {
        FullCalendar
    },
    props: {
        events: Array
    },
    data() {
        return {
            currentView: 'dayGridMonth',
            selectedEvent: null,
            calendarOptions: {
                plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
                initialView: 'dayGridMonth',
                headerToolbar: false,
                events: this.events || [],
                eventClick: this.handleEventClick,
                eventDisplay: 'block',
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                slotMinTime: '08:00:00',
                slotMaxTime: '22:00:00',
                allDaySlot: false,
                height: 'auto',
                contentHeight: 'auto',
                eventColor: '#3B82F6',
                eventTextColor: '#ffffff',
                eventBackgroundColor: '#3B82F6',
                eventBorderColor: '#3B82F6',
                businessHours: {
                    daysOfWeek: [1, 2, 3, 4, 5, 6],
                    startTime: '09:00',
                    endTime: '21:00',
                }
            }
        }
    },
    computed: {
        currentMonth() {
            if (this.$refs.calendarRef) {
                const calendarApi = this.$refs.calendarRef.getApi()
                return calendarApi.currentDataManager.data.currentDate.toLocaleDateString('ru-RU', {
                    month: 'long',
                    year: 'numeric'
                })
            }
            return new Date().toLocaleDateString('ru-RU', { month: 'long', year: 'numeric' })
        }
    },
    methods: {
        handleEventClick(info) {
            this.selectedEvent = info.event
        },
        changeView(view) {
            this.currentView = view
            if (this.$refs.calendarRef) {
                const calendarApi = this.$refs.calendarRef.getApi()
                calendarApi.changeView(view)
            }
        },
        prevMonth() {
            if (this.$refs.calendarRef) {
                const calendarApi = this.$refs.calendarRef.getApi()
                calendarApi.prev()
            }
        },
        nextMonth() {
            if (this.$refs.calendarRef) {
                const calendarApi = this.$refs.calendarRef.getApi()
                calendarApi.next()
            }
        },
        formatEventTime(start, end) {
            const startTime = new Date(start).toLocaleTimeString('ru-RU', {
                hour: '2-digit',
                minute: '2-digit'
            })
            const endTime = new Date(end).toLocaleTimeString('ru-RU', {
                hour: '2-digit',
                minute: '2-digit'
            })
            return `${startTime} - ${endTime}`
        },
        statusBadgeClass(status) {
            const classes = {
                'pending': 'bg-yellow-100 text-yellow-800 border border-yellow-200',
                'confirmed': 'bg-green-100 text-green-800 border border-green-200',
                'cancelled': 'bg-red-100 text-red-800 border border-red-200',
                'completed': 'bg-gray-100 text-gray-800 border border-gray-200'
            }
            return classes[status] || 'bg-gray-100 text-gray-800'
        },
        statusText(status) {
            const texts = {
                'pending': '⏳ Ожидает',
                'confirmed': '✅ Подтверждено',
                'cancelled': '❌ Отменено',
                'completed': '🏁 Завершено'
            }
            return texts[status] || status
        }
    }
}
</script>

<style>
.custom-calendar {
    min-height: 600px;
}

.fc .fc-toolbar {
    padding: 1rem;
    margin: 0;
}

.fc .fc-toolbar-title {
    font-size: 1.5rem;
    font-weight: 600;
}

.fc .fc-button {
    background-color: #3B82F6;
    border-color: #3B82F6;
    font-weight: 500;
}

.fc .fc-button:hover {
    background-color: #2563EB;
    border-color: #2563EB;
}

.fc .fc-button-primary:not(:disabled).fc-button-active {
    background-color: #1D4ED8;
    border-color: #1D4ED8;
}

.fc-event {
    border-radius: 6px;
    padding: 2px 4px;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.2s;
}

.fc-event:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.fc-day-today {
    background-color: #EFF6FF !important;
}
</style>
