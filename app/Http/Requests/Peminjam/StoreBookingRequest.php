<?php

namespace App\Http\Requests\Peminjam;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan import ini di atas

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Gunakan Auth::check() dan Auth::user()
        return Auth::check() && Auth::user()->role === 'peminjam';
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'exists:items,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }
}