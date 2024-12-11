<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Product extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
       // return parent::toArray($request);
       return [
        'id'=>$this->id,
        'product_type'=>$this->product_type,
        'product_name'=>$this->product_name,
        'inventory_name'=>$this->inventory_name,
        'location_inventory'=>$this->location_inventory	,
        'Sales_represen_name'=>$this->Sales_represen_name,
        'quantity'=>$this->quantity,
        'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
       ];
    }
}
