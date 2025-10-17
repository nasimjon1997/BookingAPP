<?php

namespace App\DTO;

use Carbon\Carbon;

class BookingDTO
{
    public string $name;
    public string $phone;
    public int $service_id;
    public Carbon $start_time;

    public function __construct(array $data)
    {
        $this->name = $data['name'];
        $this->phone = $data['phone'];
        $this->service_id = $data['service_id'];

        // Парсим строку времени в Carbon объект
        if (is_string($data['start_time'])) {
            $this->start_time = Carbon::parse($data['start_time']);
        } else {
            $this->start_time = $data['start_time'];
        }
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'service_id' => $this->service_id,
            'start_time' => $this->start_time,
        ];
    }
}
