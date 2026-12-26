<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Gunakan Auth::check() dan Auth::user()
        return Auth::check() && Auth::user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'asset_code' => ['required', 'string', 'max:50', 'unique:items,asset_code'],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'sub_category_id' => ['nullable', 'exists:sub_categories,id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'serial_number' => ['required', 'string', 'max:100', 'unique:items,serial_number'],
            'imei' => ['nullable', 'string', 'max:100'],
            'condition' => ['required', 'in:baik,perlu perawatan,rusak'],
            'status' => ['required', 'in:tersedia,dipinjam,maintenance,rusak'],
            'accessories_included' => ['nullable', 'string'],
            'specification' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'condition_notes' => ['nullable', 'string'],
            'item_value' => ['required', 'numeric', 'min:0'],
            'value_tier' => ['required', 'in:tinggi,menengah,rendah'],
            'daily_fine_rate' => ['required', 'numeric', 'min:0'],
        ];
    }
}
