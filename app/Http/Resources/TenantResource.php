<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TenantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'id_number' => $this->id_number,
            'has_id_photo' => (bool) $this->id_photo_path,
            'id_photo_url' => $this->id_photo_path
                ? route('api.v1.tenants.id-photo', $this->id)
                : null,
            'sumber_foto' => $this->sumber_foto,
            'entry_date' => $this->entry_date?->toDateString(),
            'exit_date' => $this->exit_date?->toDateString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
