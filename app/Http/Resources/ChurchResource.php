<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChurchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'logo' => $this->logo ? url('storage/' . $this->logo) : null,
            'is_active' => $this->is_active,
            'members_count' => $this->whenCounted('users'),
            'created_at' => $this->created_at,
        ];
    }
}