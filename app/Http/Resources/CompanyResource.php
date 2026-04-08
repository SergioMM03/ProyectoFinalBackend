<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CategoryResource;

class CompanyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'address' => $this->address,
            'contact_name' => $this->contact_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'commission_percentage' => $this->commission_percentage,
            'user_id' => $this->user_id,
            'category' => new CategoryResource($this->whenLoaded('category', $this->category)),
            'offers_count' => $this->when($this->relationLoaded('offers'), fn() => $this->offers->count()),
        ];
    }
}
