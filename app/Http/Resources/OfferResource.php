<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CompanyResource;

class OfferResource extends JsonResource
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
            'title' => $this->title,
            'regular_price' => $this->regular_price,
            'offer_price' => $this->offer_price,
            'start_date' => $this->start_date?->toDateString(),
            'end_date' => $this->end_date?->toDateString(),
            'limit_date' => $this->limit_date?->toDateString(),
            'coupon_limit' => $this->coupon_limit,
            'description' => $this->description,
            'details' => $this->details,
            'status' => $this->status,
            'created_at' => $this->created_at?->toDateTimeString(),
            'company' => $this->when($this->relationLoaded('company'), function () {
                return [
                    'id' => $this->company->id,
                    'name' => $this->company->name,
                    'category' => $this->when(
                        $this->company->relationLoaded('category') && $this->company->category,
                        function () {
                            return [
                                'id' => $this->company->category->id,
                                'name' => $this->company->category->name,
                            ];
                        }
                    ),
                ];
            }),
        ];
    }
}
