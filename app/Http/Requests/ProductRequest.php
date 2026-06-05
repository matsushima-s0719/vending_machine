<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * 誰でもこの入力チェックを使えるように「true」にする（超重要！）
     */
    public function authorize()
    {
        return true; 
    }

    /**
     * ここに共通の入力チェックルールをまとめる！
     * （さっきまでControllerに書いていたものをコピペしただけです！）
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'company_id' => 'required|integer',
            'comment' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
    public function messages()
    {
        return [
            'name.required' => '商品名を入力してください。',
            'price.required' => '価格を入力してください。',
            'price.min' => '価格は0以上で入力してください。',
            'stock.required' => '在庫数を入力してください。',
            'stock.min' => '在庫数は0以上で入力してください。',
            'company_id.required' => 'メーカーを選択してください。',
        ];
    }
}