<?php

namespace App\Http\Controllers\API;


use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\ProcessProduct;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\Product as productResources;
use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Support\Facades\Auth;

class ProductController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $product=Product::all();
       
       return $this->sendResponse(productResources::collection($product),'success');
    }

    //add my seles clinte product for remove from database
    public function store(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make($input,[
            'product_type'=>'required',
            'product_name'=>'required',
            'inventory_name'=>'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError('validator error',$validator->errors());
        }
        $product=Product::create($input);
        return $this->sendResponse(new productResources($product),'product created');
    }

   
    public function show($id)
    {
        $product=Product::find($id);
        if (is_null($product)) {
            return $this->sendError('product not found');
        }
        return $this->sendResponse(new productResources($product),'product found');
    }
   
 //for take product from inv to sales
 public function update(Request $request, Product $product)
{
    // Validate the request input
    $validator = Validator::make($request->all(), [
        'quantity' => 'required|integer|min:1', // Ensure quantity is a positive integer
    ]);

    if ($validator->fails()) {
        return $this->sendError('Validation error', $validator->errors());
    }

    $input = $request->all();
    $inputQuantity = $input['quantity'];

    // Check if requested quantity is greater than available quantity
    if ($inputQuantity > $product->quantity) {
        return response()->json(['error' => 'Your quantity is bigger than inventory quantity'], 400);
    }

    // Update the product's quantity
    $product->quantity -= $inputQuantity;

    // Get the authenticated user's name
    $user = Auth::user();
    $salesRepName = $user ? $user->name : 'Unknown';

    // Create a new ProcessProduct record
    $proProduct = ProcessProduct::create([
        'product_name' => $product->product_name,
        'product_company' => $product->product_company,
        'inventory_name' => $product->inventory_name,
        'Sales_represen_name' => $salesRepName,
        'product_quantity' => $product->quantity, // Updated quantity
        'recive_time' => now(),
        'sales_quantity' => $inputQuantity,
        'last_inventory_quantity' => $product->quantity + $inputQuantity, // Before deduction
        'last_sales_quantity' => $inputQuantity,
    ]);

    // Save updated product
    $product->save();

    // Return success response
    return $this->sendResponse(new productResources($product), 'Product updated successfully');
}
    

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy( Product $product)
    {
        $product->delete();
        return $this->sendResponse(new productResources($product),'product deleted');
    }
}
