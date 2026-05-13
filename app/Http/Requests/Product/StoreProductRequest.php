<?php

namespace App\Http\Requests\Product;

use App\Enums\ProductStatus;
use App\Http\Requests\ApiRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreProductRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'name'=>['required','string'],
            'description'=>['string'],
            'price'=>['required','numeric','min:1','max:100000'],
            'count'=>['required','int','min:0','max:1000'],
            'status'=>['required',new Enum(type: ProductStatus::class)],
            'images.*'=>['image']
            ];
    }
}
