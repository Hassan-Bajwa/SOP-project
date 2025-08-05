<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Services\SupplierServices;
use App\Http\Requests\SupplierRequest;
use Illuminate\Http\Request;

class SupplierController extends Controller
{

    public function __construct(protected SupplierServices  $supplierService)
    {
         $this->supplierService = $supplierService;
    }
    //get all suppliers
    public function index(){
     $supplier = $this->supplierService->getAllSupplier();
        return response()->json($supplier); 
    }
   //show supplier by id
    public function show($id){
         $supplier = $this->supplierService->getSupplierbyId($id);
        return response()->json($supplier);
    }
    //Create supplier store in database
    public function store(SupplierRequest $request){
        $supplier = $this->supplierService->createSupplier($request->validated());
        return response()->json($supplier, 201);
    }

    public function update(SupplierRequest $request, $id){
        $supplier = $this->supplierService->updateSupplier($id, $request->validated());
        return response()->json($supplier);
    }
    
    public function destroy($id){
        $this->supplierService->deleteSupplier($id);
            return response()->json(null, 204);
    }













}
