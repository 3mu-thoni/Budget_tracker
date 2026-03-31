<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'category_id'         => 'required|exists:categories,id',
            'type'                => 'required|in:income,expense',
            'amount'              => 'required|numeric|min:0.01',
            'description'         => 'nullable|string|max:255',
            'date'                => 'required|date',
            'tags'                => 'nullable|array',
            'tags.*'              => 'exists:tags,id',
            'is_recurring'        => 'boolean',
            'recurring_frequency' => 'nullable|required_if:is_recurring,true|in:daily,weekly,monthly,yearly',
            'recurring_ends_at'   => 'nullable|date|after:date',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_recurring' => $this->boolean('is_recurring'),
            'amount'       => str_replace(',', '', $this->amount ?? ''),
        ]);
    }
}