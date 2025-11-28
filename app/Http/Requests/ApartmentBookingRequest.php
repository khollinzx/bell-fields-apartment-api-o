<?php

namespace App\Http\Requests;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Helpers\Helper;
use App\Helpers\JsonResponseAPI;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class ApartmentBookingRequest extends BaseFormRequest
{

    public function __construct( protected Controller $controller )
    {
        parent::__construct();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        if(in_array(basename($this->url()), ['update', 'change-password'])) {
            # validate header
            if(!$this->hasHeader('Content-Type') || $this->header('Content-Type') !== 'application/json')
                throw new HttpResponseException(JsonResponseAPI::errorResponse( 'Include Content-Type and set the value to: application/json in your header.', ResponseAlias::HTTP_BAD_REQUEST));
        }
        switch (basename($this->url())) {
            case "bookings":
            case "proceed"       : return $this->validateDetails();
            case "cancel"       : return $this->validateCancellationDetails();
            case "make-refund"       : return $this->validateRefundDetails();
            case "regenerate-payment-link"       : return $this->validateRegeneratePaymentLinkDetails();
        }
    }

    /**
     * @return string[]
     */
    private function validateDetails(): array
    {
        return [
            'first_name' => "required|string",
            'last_name' => "required|string",
            'email' => "required|string|email",
            'phone' => "required|string",
            'document' => "required|string",
            'emergency_name' => "required|string",
            'emergency_phone' => "required|string",
            'agent_referral_code' => "nullable|string",
            'address' => "required|string",
            'no_of_guest' => "required|integer",
            'check_in' => "required|string|date_format:Y-m-d",
            'check_out' => "required|string|date_format:Y-m-d",
            'payment_provider' => "required|integer|exists:payment_providers,id",
            'apartment_uuid' => 'required|string|exists:apartments,uuid',
        ];
    }

    /**
     * @return string[]
     */
    private function validateCancellationDetails(): array
    {
        return [
            'cancellation_id' => 'required|integer|exists:cancellations,id',
            'reason' => 'required|string',
        ];
    }

    /**
     * @return string[]
     */
    private function validateRefundDetails(): array
    {
        return [
            'payment_provider_id' => 'required|integer|exists:payment_providers,id',
            'bank_id' => 'required|integer|exists:banks,id',
            'account_number' => 'required|numeric',
            'account_name' => 'required|string',
        ];
    }

    /**
     * @return string[]
     */
    private function validateRegeneratePaymentLinkDetails(): array
    {
        return [
            'payment_provider_id' => 'required|integer|exists:payment_providers,id',
            'check_in' => "required|string|date_format:Y-m-d",
            'check_out' => "required|string|date_format:Y-m-d",
        ];
    }

}
