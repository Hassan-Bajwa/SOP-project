<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Services\OrderItemServices;
use App\Http\Requests\OrderItemRequest;

use Illuminate\Http\Request;

class OrderItemController extends Controller
{
     public function __construct(protected OrderItemServices $orderItemServices)
    {
         $this->orderItemServices = $orderItemServices;
    }

    public function index(){
        $orderItems =$this->orderItemServices->getAllOrderItem();
        return response()->json($orderItems);
    }

    public function show($id){
        $orderItems = $this->orderItemServices->getOrderItembyId($id);
         return response()->json($orderItems);

    }

    public function store(OrderItemRequest $request){
        $orderItems = $this->orderItemServices->createOrderItem($request->validated());
        return response()->json($orderItems);
    }

    public function update(OrderItemRequest $request, $id)
    {
        $orderItems = $this->orderItemServices->updateOrderItem($id, $request->validated());
        return response()->json($orderItems);
    
     }

     public function destroy($id)
     {
         $response = $this->orderItemServices->deleteOrderItem($id);
         return response()->json($response);
     }



}






