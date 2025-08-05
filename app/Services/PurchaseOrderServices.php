<?php

namespace App\Services;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\trait\ApiResponse;

class PurchaseOrderServices
{
    use ApiResponse;
    public function getAllPurchaseOrder(Request $request)
    {    //this will get supplier and order items with purchase order
        $query = PurchaseOrder::with('supplier', 'orderItems'); 
      //return PurchaseOrder::all();
     
        // apply filter on statud
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
         //apply filter on supplier id
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }
         //apply filter on Date
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [$request->from, $request->to]);
        }

        // Sorting
        if ($request->filled('sort_by')) {
            $query->orderBy($request->sort_by, $request->get('order', 'asc'));
        }
        
         return $query->paginate(10);

    }

        public function getPurchaseOrderbyID($id)
        {
        return $this->successResponse(PurchaseOrder::findOrFail($id));
        }
     
    public function createPurchaseOrder(array $data){
          //calulated expected total 
          $calculatedTotal = collect($data['order_items'])->sum(function ($item) {
        return $item['qty'] * $item['unit_price'];
              });
              //using this Eloquent ORM Raw method query
           /* $calculatedTotal = DB::table('order_items')
                          ->where('order_id', $data['order_id'])
                        ->selectRaw('SUM(qty * unit_price) as total')
                        ->value('total'); */

           if ((float) $data['total_amount'] !== (float) $calculatedTotal) {
            return response()->json([
              'message' => "Total amount must equal sum of (qty * unit_price) for all items. Expected: $calculatedTotal"
              ], 422); 
    }
              
             $purchaseOrder = PurchaseOrder::create($data);
            $purchaseOrder->orderItems()->createMany($data['order_items']);

            return $this->successResponse($purchaseOrder);
          //return PurchaseOrder::create($data);
    }
    
    public function updatePurchaseOrder($id,array $data){
      $purchaseOrder = PurchaseOrder::findOrFail($id);
       //for status
      $currentStatus = $purchaseOrder->status;
        $newStatus = $data['status'];

         $allowedTransitions = [
        'W' => ['P'],
        'P' => ['A', 'R'],
          ];

    // If current status is not in allowed list OR new status is not valid transition
    if (!isset($allowedTransitions[$currentStatus]) || !in_array($newStatus, $allowedTransitions[$currentStatus])) {
        return response()->json([
            'message' => "Invalid status transition from $currentStatus to $newStatus."
        ], 422);
    }

        // Calculate expected total
         $calculatedTotal = collect($data['order_items'])->sum(function ($item) {
        return $item['qty'] * $item['unit_price'];
       });
      /* //using this eloquent ORM Raw Method 
        $calculatedTotal = DB::table('order_items')
                        ->where('order_id', $data['order_id'])
                        ->selectRaw('SUM(qty * unit_price) as total')
                        ->value('total'); */

        if ((float) $data['total_amount'] !== (float) $calculatedTotal) {
          return response()->json([
          'message' => "Total amount must equal sum of (qty * unit_price) for all items. Expected: $calculatedTotal"
        ], 422);  
    } 
         
          $purchaseOrder->update($data);
          $purchaseOrder->orderItems()->delete(); // remove old items
          $purchaseOrder->orderItems()->createMany($data['order_items']);
          $purchaseOrder->update($data);

          return $this->successResponse($purchaseOrder);

    }
    public function deletePurchaseOrder($id){
        $purchaseOrder=PurchaseOrder::findOrFail($id)->delete();
        return $this->successResponse([], 'Purchase order deleted successfully');

       }
}
