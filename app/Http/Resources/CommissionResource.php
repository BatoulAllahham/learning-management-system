<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommissionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'teacher_percentage' => $this->teacher_percentage,
            'platform_percentage' => $this->platform_percentage,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
