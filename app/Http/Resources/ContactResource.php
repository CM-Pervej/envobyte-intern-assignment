<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'vault_id' => $this->vault_id,

            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'nickname' => $this->nickname,

            'is_favorite' => \Illuminate\Support\Facades\DB::table('contact_vault_user')
                ->where('contact_id', $this->id)
                ->where('user_id', $request->user()->id)
                ->value('is_favorite') ?? false,
            'personal_note' => $this->personal_note,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}