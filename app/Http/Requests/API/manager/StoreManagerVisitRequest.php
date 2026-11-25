<?php

namespace App\Http\Requests\API\Manager;

use Illuminate\Foundation\Http\FormRequest;

class StoreManagerVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sales_rep_id'     => ['required', 'integer', 'exists:users,id'],
            'account_id'  => ['required', 'integer', 'exists:accounts,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'visit_date'  => ['required', 'date', 'after_or_equal:today'],
            'start_time'  => ['required', 'date_format:H:i'],
            'end_time'    => ['required', 'date_format:H:i', 'after:start_time'],
            'is_urgent'   => ['nullable', 'integer'],
            'notes'       => ['nullable', 'string', 'max:1000'],
        ];
    }
}