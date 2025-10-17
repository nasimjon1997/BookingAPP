<template>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Бронирование услуг</h1>
            <p>Выберите услугу и удобное время для записи</p>
        </div>
        </div>

        <!-- Progress Steps -->
</template>

<script>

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