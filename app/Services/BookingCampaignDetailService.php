<?php

namespace App\Services;

use App\Enums\ServiceResponseMessage;
use App\Helpers\GenericServiceResponse;
use App\Models\Apartment;
use App\Models\BookingCampaign;
use App\Models\BookingCampaignDetail;
use App\Models\ScheduleATour;
use Illuminate\Support\Facades\Log;

class BookingCampaignDetailService
{
    protected GenericServiceResponse $response;
    public function __construct()
    {
        $this->response = new GenericServiceResponse(false, ServiceResponseMessage::ERROR_OCCURRED);
    }

    /**
     * this performs the creation of new roles
     *
     * @param array $dto
     * @param int $campaign_id
     * @return GenericServiceResponse
     */
    public function create(array $dto, int $campaign_id): GenericServiceResponse
    {
        try {
            $apartment = Apartment::repo()->findSingleByWhereClause(['id' => $dto['apartment_id']]);
            if (! $apartment) {
                $this->response->message = ServiceResponseMessage::APARTMENT_NOT_FOUND;
                return $this->response;
            };
            $campaign = BookingCampaign::repo()->findSingleByWhereClause(['id' => $campaign_id]);
            if (! $campaign) {
                $this->response->message = ServiceResponseMessage::CAMPAIGN_NOT_FOUND;
                return $this->response;
            };
            $campaign_detail = BookingCampaignDetail::repo()->findSingleByWhereClause(['booking_campaign_id' => $campaign->id, 'apartment_id' => $apartment->id]);
            if ($campaign_detail) {
                $this->response->message = ServiceResponseMessage::CAMPAIGN_APARTMENT_EXIST;
                return $this->response;
            };
            /** @var BookingCampaignDetail $data */
            $data = BookingCampaignDetail::repo()->createModel([
                'apartment_id' => $dto['apartment_id'],
                'booking_campaign_id' => $campaign->id,
                'price' => $dto['price'],
                'caution_fee' => $dto['caution_fee'],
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
     * @param array $dto
     * @param string|int $id
     * @return GenericServiceResponse
     */
    public function update(array $dto, string|int $campaign_id,  string|int $campaign_detail_id): GenericServiceResponse
    {
        try {
            $campaign_detail = BookingCampaignDetail::repo()->findSingleByWhereClause(['booking_campaign_id' => $campaign_id, 'id' => $campaign_detail_id]);
            if (!$campaign_detail) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            /** @var BookingCampaignDetail $data */
            $data = BookingCampaignDetail::repo()->updateByIdAndGetBackRecord($campaign_detail->id, [
                'price' => $dto['price'],
                'caution_fee' => $dto['caution_fee'],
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
    public function findRecord(string|int $campaign_id, string|int $id): GenericServiceResponse
    {
        try {
            $data = BookingCampaignDetail::repo()->findSingleByWhereClause(['id' => $id, 'booking_campaign_id' => $campaign_id]);
            if (! $data) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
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
            $model = BookingCampaignDetail::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $model) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            $this->response->status = true;
            $this->response->data = ScheduleATour::repo()->deleteById($model->id);
            $this->response->message = ServiceResponseMessage::DELETE_SUCCESSFUL;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }
}
