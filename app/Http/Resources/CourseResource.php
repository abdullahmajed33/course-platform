<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    // Convert course data to JSON
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'title' => $this->title,

            'description' => $this->description,

            'price' => $this->price,

            'level' => $this->level,

            'instructors' => $this->instructors->map(
                function ($instructor) {
                    return [
                        'id' => $instructor->id,
                        'full_name' => $instructor->full_name,
                        'email' => $instructor->email
                    ];
                }
            ),

            'created_at' => $this->created_at
                ?->format('Y-m-d H:i:s'),

            'updated_at' => $this->updated_at
                ?->format('Y-m-d H:i:s')
        ];
    }
}