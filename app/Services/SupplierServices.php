<?php

namespace App\Services;

use App\Models\Supplier;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\SupplierRequest;
use App\Trait\ApiResponse;

class SupplierServices
{
     use ApiResponse;
    public function getAllSupplier(){
        $suppliers = Supplier::all();
        return $this->successResponse($suppliers);
    }
    public function getSupplierbyId($id){
        $supplier = Supplier::findOrFail($id);
        return $this->successResponse($supplier);
    }

    public function createSupplier(array $data){
        $supplier = Supplier::create($data);
        return $this->successResponse($supplier, 'Supplier created successfully', 201);
    }

    public function updateSupplier($id, array $data){
        $supplier=Supplier::findOrFail($id);
        $supplier->update($data);
        return $this->successResponse($supplier, 'Supplier updated successfully');
    }

    public function deleteSupplier($id){
        $supplier = Supplier::findOrFail($id)->delete();
        return $this->successResponse([], 'Supplier deleted successfully');
    }
    


}
