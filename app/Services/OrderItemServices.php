<?php

namespace App\Services;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Validator;
use App\Trait\ApiResponse;

class OrderItemServices
{
    use ApiResponse;
     public function getAllOrderItem(){
        return $this->successResponse(OrderItem::all());
     }

     public function getOrderItembyId($id){
         return $this->successResponse(OrderItem::findOrFail($id));
     }

     public function createOrderItem(array $data){
              return $this->successResponse(OrderItem::create($data), 'Order item created successfully', 201);
     }

     public function updateOrderItem($id, array $data){
             $orderItem=OrderItem::findOrFail($id);
                $orderItem->update($data);
                return $this->successResponse($orderItem, 'Order item updated successfully');
     }
        public function deleteOrderItem($id){
            $orderItem = OrderItem::findOrFail($id)->delete();
            return $this->successResponse([], 'Order item deleted successfully');
        }
  
     
}
