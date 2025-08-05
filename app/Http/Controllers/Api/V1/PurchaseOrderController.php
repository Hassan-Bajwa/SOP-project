<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseOrderRequest;
use App\Services\PurchaseOrderServices;

use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
      public function __construct(protected PurchaseOrderServices $purchaseOrderService)
    {
         $this->purchaseOrderService = $purchaseOrderService;
    }

    public function index(Request $request)
    { 
        $purchaseOrder = $this->purchaseOrderService->getAllPurchaseOrder($request);
        return response()->json($purchaseOrder);
    }

    public function show($id){
        $purchaseOrder = $this->purchaseOrderService->getPurchaseOrderById($id);
        return response()->json($purchaseOrder);
    }

    public function store(PurchaseOrderRequest $request)
    {
       $purchaseOrder = $this->purchaseOrderService->createPurchaseOrder($request->validated());
            return response()->json($purchaseOrder , 201);
    }

    public function update(PurchaseOrderRequest $request, $id)
    {
       $purchaseOrder = $this->purchaseOrderService->updatePurchaseOrder($id, $request->validated());
            return response()->json($purchaseOrder);
    }
    public function destroy($id)
    {
       $purchaseOrder=$this->purchaseOrderService->deletePurchaseOrder($id);
            return response()->json($purchaseOrder, 204);
    }

}
