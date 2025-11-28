<?php
namespace App\Services;


use App\Enums\ServiceResponseMessage;
use App\Helpers\GenericServiceResponse;
use App\Models\PaymentProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentGatewayService {

    protected GenericServiceResponse $response;
    public function __construct()
    {
        $this->response = new GenericServiceResponse(false, ServiceResponseMessage::ERROR_OCCURRED);
    }

    /**
     * @var string|null
     */
    var $PAYMENT_SERVICE = null;

    private function setPaymentGatewayService(string $class_name): void
    {
        #Get the active service provider from Database
        $this->PAYMENT_SERVICE = Str::of(trim($class_name?? "PAYSTACK"))->studly();

        $service = "\App\Abstractions\Implementations\PaymentProviders\\" . $this->PAYMENT_SERVICE . "Service";
        if(class_exists($service)) {
            $this->PAYMENT_SERVICE = new $service();
            Log::info("processing through: $service");
        }
    }

    /**
     * This gets the current active Mail service provider
     */
    public function getProvider(string $className)
    {
        self::setPaymentGatewayService($className);
        return new $this->PAYMENT_SERVICE();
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
            $data = PaymentProvider::repo()->findSingleByWhereClause(['id' => $value]);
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
     * this performs pulling of role records
     *
     * @param string|int $id
     * @return GenericServiceResponse
     */
    public function toggleRecord(string|int $id): GenericServiceResponse
    {
        try {
            $data = PaymentProvider::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $data) return $this->response;
            $this->response->status = true;
            $this->response->data = PaymentProvider::repo()->updateByIdAndGetBackRecord($id, ['is_active' => !$data->is_active]);
            $this->response->message = ServiceResponseMessage::UPDATE_ACTION_WAS_SUCCESSFULLY;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }
}
