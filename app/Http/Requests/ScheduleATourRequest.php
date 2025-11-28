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

class ScheduleATourRequest extends BaseFormRequest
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
            case "schedule-a-tour"       : return $this->validateProfile();
            case "change-password"       : return $this->validatePassword();
            case "upload-image"       : return $this->validateUploadImage();
        }
    }

    /**
     * @return string[]
     */
    private function validateProfile(): array
    {
        return [
            'first_name' => "required|string",
            'last_name' => "required|string",
            'email' => "required|email",
            'phone' => 'required|string',
            'time' => 'required|string',
            'date' => 'required|string',
            'apartment' => 'required|string',
        ];
    }

    /**
     * @return string[]
     */
    private function validatePassword(): array
    {
        return [
            'password' => "required|string|min:6",
            'confirmedPassword' => "required|string|same:password|min:6"
        ];
    }

    /**
     * @return string[]
     */
    private function validateUploadImage(): array
    {
        return [
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    /**
     * @return array
     */
//    public function messages(): array
//    {
//        return Helper::customErrorMessages();
//    }
}
