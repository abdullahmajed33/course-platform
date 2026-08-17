<?php

namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource{
    // Convert the course model to a JSON array
    public function toArray(Request $request): array{
        return [
            // Return the course ID
            'id' => $this->id,

            // Return the course title
            'title' => $this->title,

            // Return the course description
            'description' => $this->description,

            // Return the course price
            'price' => $this->price,

            // Return the course level
            'level' => $this->level,

            // Return all instructors assigned to the course
            'instructors' => $this->instructors->map(
                function ($instructor) {
                    return [
                        // Return the instructor ID
                        'id' => $instructor->id,

                        // Return the instructor full name
                        'full_name' => $instructor->full_name,

                        // Return the instructor email
                        'email' => $instructor->email
                    ];
                }
            ),
            // Return the course creation date
            'created_at' => $this->created_at
                ?->format('Y-m-d H:i:s'),

            // Return the last course update date
            'updated_at' => $this->updated_at
                ?->format('Y-m-d H:i:s')
        ];
    }
}