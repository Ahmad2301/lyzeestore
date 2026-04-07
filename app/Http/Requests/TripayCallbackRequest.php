<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TripayCallbackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Allow all requests, verification is done in controller
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Basic validation for required fields
            'merchant_ref' => 'required|string',
            'status' => 'required|string',
        ];
    }

    /**
     * Get the raw JSON payload for signature verification.
     */
    public function getRawPayload(): string
    {
        return $this->getContent();
    }

    /**
     * Get the callback signature from header.
     */
    public function getCallbackSignature(): ?string
    {
        return $this->header('X-Callback-Signature');
    }
}
