<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'employee_code' => 'EMP-' . str_pad(
                $this->id,
                4,
                '0',
                STR_PAD_LEFT
            ),

            'name' => $this->name,

            'email' => $this->email,

            'phone' => $this->phone,

            'profile_image_url' => $this->profile_image_url,

            'department_id' => $this->department_id,

            'department' => $this->whenLoaded(
                'department',
                fn () => [
                    'id' => $this->department->id,
                    'name' => $this->department->name,
                ]
            ),

            'designation' => $this->designation,

            'salary' => $this->salary,

            'joining_date' => $this->joining_date
                ->format('Y-m-d'),

            'status' => $this->status,

            'created_at' => $this->created_at
                ?->toISOString(),

            'updated_at' => $this->updated_at
                ?->toISOString(),
        ];
    }
}