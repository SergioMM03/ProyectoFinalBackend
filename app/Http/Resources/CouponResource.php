<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\OfferResource;

class CouponResource extends JsonResource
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
            'code' => $this->code,
            'status' => $this->status,
            'expiration_date' => $this->expiration_date,
            'created_at' => $this->created_at?->toDateTimeString(),
            'offer' => new OfferResource($this->whenLoaded('offer')),
            'purchase' => $this->when($this->relationLoaded('purchase'), function () {
                return [
                    'id' => $this->purchase->id,
                    'total_amount' => $this->purchase->total_amount,
                    'client' => $this->when(
                        $this->purchase->relationLoaded('client') && $this->purchase->client,
                        function () {
                            return [
                                'id' => $this->purchase->client->id,
                                'first_name' => $this->purchase->client->first_name,
                                'last_name' => $this->purchase->client->last_name,
                            ];
                        }
                    ),
                ];
            }),
        ];
    }
}
