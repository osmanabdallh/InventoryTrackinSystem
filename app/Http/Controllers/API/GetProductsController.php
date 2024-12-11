<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\ProcessProduct;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\Product as productResources;
use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class GetProductsController extends BaseController
{
    public function getByInventoryName(Request $request)
    {
        // Validate that the inventory_name parameter is provided
        $request->validate([
            'inventory_name' => 'required|string|max:255',
        ]);
        // Retrieve the inventory name from the query parameters
        $inventoryName = $request->query('inventory_name');

        // Find products that match the provided inventory name
        $products = Product::where('inventory_name', $inventoryName)->get();

        // Check if any products were found
        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No products found for the specified inventory',
            ], 404);
        }

       // Return the found products as a collection
        return response()->json([
            'success' => true,
            'data' => productResources::collection($products),
            'message' => 'Products found',
        ]);
    }
   public function updateLastSalesQuantity(Request $request, $ppid) {
    // Validate the input
    $request->validate([
        'number' => 'required|integer|min:1', // Ensure the number is a positive integer
    ]);

    $number = $request->input('number');

    return DB::transaction(function () use ($ppid, $number) {
        // Find the ProcessProduct by ppid
        $lastSalesData = ProcessProduct::find($ppid);

        // Check if the record exists
        if (is_null($lastSalesData)) {
            return response()->json([
                'success' => false,
                'message' => 'ProcessProduct not found',
            ], 404);
        }

        // Check if the provided number is larger than last_sales_quantity
        if ($number > $lastSalesData->last_sales_quantity) {
            return response()->json([
                'success' => false,
                'message' => 'The number provided is larger than last_sales_quantity.',
            ], 400);
        }

        // Update last_sales_quantity
        $lastSalesData->last_sales_quantity -= $number;
        $lastSalesData->save();

        return response()->json([
            'success' => true,
            'data' => [
                'ppid' => $lastSalesData->ppid,
                'updated_last_sales_quantity' => $lastSalesData->last_sales_quantity,
            ],
            'message' => 'last_sales_quantity updated successfully.',
        ]);
    });
      
    }

 




    public function getProductQuantityFromSales($id)
    {
        // Find the product by ID
        $product = Product::find($id);
    
        // Check if the product exists
        if (is_null($product)) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }
    
        // Get the last sales data from the ProcessProduct table
        $lastSalesData = ProcessProduct::where('product_name', $product->product_name)
            ->where('product_company', $product->product_company)
            ->orderBy('recive_time', 'desc')
            ->first();
    
        // Calculate the current quantity
        if ($lastSalesData) {
            // Update the product quantity
            $product->quantity += $lastSalesData->last_sales_quantity;
    
            // Update last_sales_quantity and sales_quantity to 0
            $lastSalesData->last_sales_quantity = 0;
            $lastSalesData->sales_quantity = 0;
            $lastSalesData->save(); // Save the changes to the ProcessProduct
    
            // Save the updated product quantity
            $product->save();
        }
    
        // Return the current quantity
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $product->id,
                'product_name' => $product->product_name,
                'product_quantity' => $product->quantity,
                'last_sales_quantity' => $lastSalesData ? $lastSalesData->last_sales_quantity : 0, // Ensure it returns 0 if not found
                'inventory_name' => $product->inventory_name,
            ],
            'message' => 'Product quantity retrieved successfully',
        ]);
    }
 

public function getProductsBySalesQuantity()
{
    // Fetch product name and sales_quantity where sales_quantity is greater than 0
    $products = ProcessProduct::where('sales_quantity', '>', 0)
        ->orderBy('sales_quantity', 'desc')
        ->get(['product_name', 'sales_quantity']); // Select only the required fields

    // Check if products exist
    if ($products->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No products found with sales_quantity greater than 0.',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $products,
        'message' => 'Products retrieved successfully.',
    ]);
}
}


