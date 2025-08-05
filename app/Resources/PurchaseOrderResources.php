<?php

namespace App\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseOrderResources extends JsonResource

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
            "supplier_id"=> $this->supplier_id,
            'order_no' => $this->order_no,
            'status' => $this->status,
            'total_amount' => $this->total_amount,
        ];
         
    }
}
