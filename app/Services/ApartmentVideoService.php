<?php

namespace App\Services;

use App\DTOs\ApartmentBookingDto\BookApartmentDto;
use App\DTOs\ApartmentDto\ApartmentDto;
use App\DTOs\ApartmentImageDto\ApartmentImageDto;
use App\DTOs\ApartmentVideoDto\ApartmentVideoDto;
use App\Enums\ServiceResponseMessage;
use App\Helpers\AwsUploadToBucket;
use App\Helpers\GenericServiceResponse;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Models\ApartmentImage;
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

class ApartmentVideoService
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
     * @param ApartmentVideoDto $dto
     * @return GenericServiceResponse
     */
    public function create(string|int $id, ApartmentVideoDto $dto): GenericServiceResponse
    {
        try {
            /** @var ApartmentVideo $data */
            $data = ApartmentVideo::repo()->createModel([
                'url' => $dto->url,
                'apartment_id' => $id,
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
     * @param ApartmentVideoDto $dto
     * @return GenericServiceResponse
     */
    public function update( int|string $id, ApartmentVideoDto $dto): GenericServiceResponse
    {
        try {
            $record = ApartmentVideo::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $record) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            /** @var ApartmentVideo $data */
            $data = ApartmentVideo::repo()->updateByIdAndGetBackRecord($id,[
                'url' => $dto->url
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
            $data = ApartmentVideo::repo()->findSingleByWhereClause(['id' => $value]);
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
            $model = ApartmentVideo::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $model) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            $this->response->status = true;
            $this->response->data = ApartmentVideo::repo()->deleteById($model->id);
            $this->response->message = ServiceResponseMessage::DELETE_SUCCESSFUL;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }
}
