<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                'string',
                'regex:/^\+7\s\d{3}\s\d{3}-\d{2}-\d{2}$/'
            ],
            'service_id' => 'required|integer|exists:services,id',
            'start_time' => 'required|date_format:Y-m-d H:i:s',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Имя обязательно для заполнения',
            'phone.required' => 'Телефон обязателен для заполнения',
            'phone.regex' => 'Телефон должен быть в формате: +7 999 123-45-67',
            'service_id.required' => 'Выберите услугу',
            'service_id.exists' => 'Выбранная услуга не существует',
            'start_time.required' => 'Время начала обязательно',
            'start_time.date_format' => 'Неверный формат времени',
        ];
    }
    public function attributes(): array
    {
        return [
            'name' => 'имя',
            'phone' => 'телефон',
            'service_id' => 'услуга',
            'start_time' => 'время начала',
        ];
    }
}
