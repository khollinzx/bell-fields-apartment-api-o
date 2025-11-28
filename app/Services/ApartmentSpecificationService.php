<?php

namespace App\Services;

use App\DTOs\ApartmentBookingDto\BookApartmentDto;
use App\DTOs\ApartmentDto\ApartmentDto;
use App\DTOs\ApartmentImageDto\ApartmentImageDto;
use App\DTOs\ApartmentSpecificationDto\ApartmentSpecificationDto;
use App\Enums\ServiceResponseMessage;
use App\Helpers\AwsUploadToBucket;
use App\Helpers\GenericServiceResponse;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Models\ApartmentImage;
use App\Models\ApartmentSpecification;
use App\Models\ApartmentVideo;
use App\Models\PaymentProvider;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserEmergencyContact;
use App\Utils\Constants;
use App\Utils\Utils;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class ApartmentSpecificationService
{
    protected GenericServiceResponse $response;
    public function __construct()
    {
        $this->response = new GenericServiceResponse(false, ServiceResponseMessage::ERROR_OCCURRED);
    }

    /**
     * this performs the creation of new roles
     *
     * @param string|int $id
     * @param ApartmentSpecificationDto $dto
     * @return GenericServiceResponse
     */
    public function create(string|int $id, ApartmentSpecificationDto $dto): GenericServiceResponse
    {
        try {
            $record = ApartmentSpecification::repo()->findSingleByWhereClause(['apartment_id' => $id]);
            if ($record) {
                $this->response->message = ServiceResponseMessage::ALREADY_EXISTS_RECORD;
                return $this->response;
            };
            /** @var ApartmentSpecification $data */
            $data = ApartmentSpecification::repo()->createModel([
                'no_of_bedroom' => $dto->no_of_bedroom,
                'no_of_bathroom' => $dto->no_of_bathroom,
                'no_of_sqft' => $dto->no_of_sqft,
                'has_laundry' => $dto->has_laundry,
                'has_gym' => $dto->has_gym,
                'has_air_conditioning' => $dto->has_air_conditioning,
                'has_wifi' => $dto->has_wifi,
                'has_kitchen' => $dto->has_kitchen,
                'has_parking_space' => $dto->has_parking_space,
                'has_swimming_pool' => $dto->has_swimming_pool,
                'has_lounge' => $dto->has_lounge,
                'has_security' => $dto->has_security,
            ]);
            if (! $data) return $this->response;
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::CREATE_ACTION_WAS_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * this performs the creation of new roles
     *
     * @param int|string $id
     * @param ApartmentSpecificationDto $dto
     * @return GenericServiceResponse
     */
    public function update( int|string $id, ApartmentSpecificationDto $dto): GenericServiceResponse
    {
        try {
            $record = ApartmentSpecification::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $record) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            /** @var ApartmentSpecification $data */
            $data = ApartmentSpecification::repo()->updateByIdAndGetBackRecord($id,[
                'no_of_bedroom' => $dto->no_of_bedroom,
                'no_of_bathroom' => $dto->no_of_bathroom,
                'no_of_sqft' => $dto->no_of_sqft,
                'has_laundry' => $dto->has_laundry,
                'has_gym' => $dto->has_gym,
                'has_air_conditioning' => $dto->has_air_conditioning,
                'has_wifi' => $dto->has_wifi,
                'has_kitchen' => $dto->has_kitchen,
                'has_parking_space' => $dto->has_parking_space,
                'has_swimming_pool' => $dto->has_swimming_pool,
                'has_lounge' => $dto->has_lounge,
                'has_security' => $dto->has_security,
                'apartment_id' => $id,
            ]);
            if (! $data) return $this->response;
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::UPDATE_ACTION_WAS_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * this performs pulling of role records
     *
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function findRecord(string|int $value): GenericServiceResponse
    {
        try {
            $data = ApartmentSpecification::repo()->findSingleByWhereClause(['id' => $value]);
            if (! $data) return $this->response;
            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::RETRIEVED_DATA_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * @param int|string $id
     * @return GenericServiceResponse
     */
    public function delete(int|string $id): GenericServiceResponse
    {
        try {
            $model = ApartmentSpecification::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $model) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            $this->response->status = true;
            $this->response->data = ApartmentSpecification::repo()->deleteById($model->id);
            $this->response->message = ServiceResponseMessage::DELETE_SUCCESSFUL;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }
}
