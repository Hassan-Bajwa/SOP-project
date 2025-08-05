<?php

namespace App\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //return parent::toArray($request);
        return [
            "id"=> $this->id,
            "purchase_order_id"=> $this->purchase_order_id,
            'sku' => $this->sku,
            'description' => $this->description,
            'qty' => $this->qty,
            'unit_price' => $this->unit_price,
        ];
    }
}