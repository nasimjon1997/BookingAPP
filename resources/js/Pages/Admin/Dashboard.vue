<template>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 p-6">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">🚀 Админ-панель Extreme Pro</h1>
            <nav class="mt-4 flex space-x-4 flex-wrap gap-2">
                <a href="/admin/dashboard" class="text-blue-600 font-medium border-b-2 border-blue-600 pb-1">Дашборд</a>
                <a href="/admin/bookings" class="text-gray-600 hover:text-blue-600 hover:border-b-2 hover:border-blue-600 pb-1">Бронирования</a>
                <a href="/admin/calendar" class="text-gray-600 hover:text-blue-600 hover:border-b-2 hover:border-blue-600 pb-1">Календарь</a>
                <a href="/" class="text-gray-600 hover:text-blue-600 hover:border-b-2 hover:border-blue-600 pb-1">← На сайт</a>
            </nav>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-xl">
                        <span class="text-2xl">📊</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Всего броней</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-xl">
                        <span class="text-2xl">📅</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Сегодня</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.today }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-xl">
                        <span class="text-2xl">⏰</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Предстоящие</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.upcoming }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100">
                <div class="flex items-center">
                    <div class="p-3 bg-red-100 rounded-xl">
                        <span class="text-2xl">⚠️</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Ожидают</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.pending }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Status Chart -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">📈 Статусы бронирований</h3>
                <div class="h-64">
                    <canvas ref="statusChart"></canvas>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-2 text-sm">
                    <div v-for="(count, status) in chartData.status" :key="status"
                         class="flex items-center justify-between p-2 bg-gray-50 rounded">
                        <span :class="statusColorClass(status)" class="font-medium">
                            {{ statusText(status) }}
                        </span>
                        <span class="font-bold text-gray-700">{{ count }}</span>
                    </div>
                </div>
            </div>

            <!-- Services Chart -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">🏍️ Популярность услуг</h3>
                <div class="h-64">
                    <canvas ref="servicesChart"></canvas>
                </div>
                <div class="mt-4 space-y-2 text-sm">
                    <div v-for="service in chartData.services" :key="service.name"
                         class="flex items-center justify-between p-2 bg-gray-50 rounded">
                        <span class="font-medium text-gray-700">{{ service.name }}</span>
                        <span class="font-bold text-blue-600">{{ service.count }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Weekly Stats -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">📅 Бронирования за последние 7 дней</h3>
            <div class="h-64">
                <canvas ref="weeklyChart"></canvas>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <button @click="refreshData" class="bg-white rounded-xl shadow-lg p-4 hover:shadow-xl transition-all duration-300 border border-gray-100 text-left group">
                <div class="flex items-center">
                    <span class="text-2xl mr-3 group-hover:scale-110 transition-transform">🔄</span>
                    <div>
                        <p class="font-medium text-gray-900">Обновить</p>
                        <p class="text-sm text-gray-500">Обновить данные</p>
                    </div>
                </div>
            </button>

            <a href="/admin/bookings?status=pending" class="bg-white rounded-xl shadow-lg p-4 hover:shadow-xl transition-all duration-300 border border-gray-100 text-left group">
                <div class="flex items-center">
                    <span class="text-2xl mr-3 group-hover:scale-110 transition-transform">👀</span>
                    <div>
                        <p class="font-medium text-gray-900">Ожидающие</p>
                        <p class="text-sm text-gray-500">{{ stats.pending }} броней</p>
                    </div>
                </div>
            </a>

            <a :href="'/admin/bookings?date=' + today" class="bg-white rounded-xl shadow-lg p-4 hover:shadow-xl transition-all duration-300 border border-gray-100 text-left group">
                <div class="flex items-center">
                    <span class="text-2xl mr-3 group-hover:scale-110 transition-transform">📋</span>
                    <div>
                        <p class="font-medium text-gray-900">На сегодня</p>
                        <p class="text-sm text-gray-500">{{ stats.today }} броней</p>
                    </div>
                </div>
            </a>

            <a href="/admin/calendar" class="bg-white rounded-xl shadow-lg p-4 hover:shadow-xl transition-all duration-300 border border-gray-100 text-left group">
                <div class="flex items-center">
                    <span class="text-2xl mr-3 group-hover:scale-110 transition-transform">🗓️</span>
                    <div>
                        <p class="font-medium text-gray-900">Календарь</p>
                        <p class="text-sm text-gray-500">Просмотр расписания</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Recent Bookings -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">📋 Последние бронирования</h2>
                <a href="/admin/bookings" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                    Все бронирования <span class="ml-1">→</span>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Клиент</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Услуга</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Дата/Время</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Статус</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Действия</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="booking in recentBookings" :key="booking.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ booking.name }}</div>
                            <div class="text-sm text-gray-500">{{ booking.phone }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ booking.service.name }}</div>
                            <div class="text-sm text-gray-500">{{ booking.service.duration_minutes }} мин • {{ booking.service.price }} ₽</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ formatDate(booking.start_time) }}</div>
                            <div class="text-sm text-gray-500">{{ formatTime(booking.start_time) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="statusBadgeClass(booking.status)" class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full">
                                    {{ statusText(booking.status) }}
                                </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/admin/bookings" class="text-blue-600 hover:text-blue-900 mr-3">👁️ Просмотр</a>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script>
import { Chart, registerables } from 'chart.js'

export default {
    props: {
        stats: Object,
        recentBookings: Array,
        chartData: Object
    },
    data() {
        return {
            today: new Date().toISOString().split('T')[0],
            statusChart: null,
            servicesChart: null,
            weeklyChart: null
        }
    },
    mounted() {
        Chart.register(...registerables)
        this.renderCharts()
    },
    methods: {
        refreshData() {
            window.location.reload()
        },
        formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('ru-RU', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            })
        },
        formatTime(dateString) {
            return new Date(dateString).toLocaleTimeString('ru-RU', {
                hour: '2-digit',
                minute: '2-digit'
            })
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
        },
        statusColorClass(status) {
            const classes = {
                'pending': 'text-yellow-600',
                'confirmed': 'text-green-600',
                'cancelled': 'text-red-600',
                'completed': 'text-gray-600'
            }
            return classes[status] || 'text-gray-600'
        },
        renderCharts() {
            // Status Chart (Doughnut)
            this.renderStatusChart()

            // Services Chart (Bar)
            this.renderServicesChart()

            // Weekly Chart (Line)
            this.renderWeeklyChart()
        },
        renderStatusChart() {
            const statusCtx = this.$refs.statusChart
            if (statusCtx && this.chartData.status) {
                const statusLabels = Object.keys(this.chartData.status).map(this.statusText)
                const statusData = Object.values(this.chartData.status)
                const backgroundColors = Object.keys(this.chartData.status).map(status => {
                    const colors = {
                        'pending': '#F59E0B',
                        'confirmed': '#10B981',
                        'cancelled': '#EF4444',
                        'completed': '#6B7280'
                    }
                    return colors[status] || '#9CA3AF'
                })

                this.statusChart = new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: statusLabels,
                        datasets: [{
                            data: statusData,
                            backgroundColor: backgroundColors,
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true
                                }
                            }
                        },
                        cutout: '60%'
                    }
                })
            }
        },
        renderServicesChart() {
            const servicesCtx = this.$refs.servicesChart
            if (servicesCtx && this.chartData.services) {
                const serviceLabels = this.chartData.services.map(s => s.name)
                const serviceData = this.chartData.services.map(s => s.count)

                this.servicesChart = new Chart(servicesCtx, {
                    type: 'bar',
                    data: {
                        labels: serviceLabels,
                        datasets: [{
                            label: 'Количество броней',
                            data: serviceData,
                            backgroundColor: [
                                '#3B82F6',
                                '#60A5FA',
                                '#10B981',
                                '#34D399',
                                '#F59E0B',
                                '#F97316'
                            ],
                            borderWidth: 0,
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    drawBorder: false
                                },
                                ticks: {
                                    stepSize: 1
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                })
            }
        },
        renderWeeklyChart() {
            const weeklyCtx = this.$refs.weeklyChart
            if (weeklyCtx && this.chartData.weekly) {
                const dates = this.chartData.weekly.map(item =>
                    new Date(item.date).toLocaleDateString('ru-RU', { day: 'numeric', month: 'short' })
                )
                const counts = this.chartData.weekly.map(item => item.count)

                this.weeklyChart = new Chart(weeklyCtx, {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'Бронирований в день',
                            data: counts,
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#3B82F6',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    drawBorder: false
                                },
                                ticks: {
                                    stepSize: 1
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                })
            }
        }
    },
    beforeUnmount() {
        if (this.statusChart) {
            this.statusChart.destroy()
        }
        if (this.servicesChart) {
            this.servicesChart.destroy()
        }
        if (this.weeklyChart) {
            this.weeklyChart.destroy()
        }
    }
}
</script>
