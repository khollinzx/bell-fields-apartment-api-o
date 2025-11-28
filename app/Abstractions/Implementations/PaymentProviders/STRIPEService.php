<?php


namespace App\Abstractions\Implementations\PaymentProviders;


use App\Abstractions\AbstractClasses\PaymentProvider;
use App\Abstractions\Implementations\ExternalCalls\ExternalAPIService;
use App\Models\Payment;
use App\Models\Status;
use App\Models\User;
use App\Models\UserCard;
use App\Models\UserSaving;
use App\Models\Withdrawal;
use App\Repositories\PaymentRepository;
use App\Repositories\UserCardRepository;
use App\Repositories\UserSavingsRepository;
use App\Repositories\WithdrawalRepository;
use App\Services\HTTPRequestService;
use App\Services\WebhookService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * This handles all the payment flow of Paystack.
 * It extends the service of the Abstract class and implements all the functions of the PaymentGatewayInterface
 * Class Paystack
 * @package App\Abstractions\Implementations\Payments
 */
class STRIPEService extends PaymentProvider
{


    public function getUri(): string
    {
        // TODO: Implement getUri() method.
    }

    /**
     * @return array
     */
    public function getHeaderConfig(): array
    {
        return [
            "Authorization: Bearer " . config('services.paystack.secretKey'),
            "Accept: application/json",
            "Content-Type: application/json",
            "Cache-Control: no-cache"
        ];
    }

    public function handleWebhookEvent(array $payload): void
    {
        try {
            Log::alert("Stripe-Webhook payment response.");
            $data           = $payload['data'];
            $status         = $data['status'];
            # handle the different implementation
            if ($payload['event'] === 'charge.success' && $status === 'success') {
                $reference  = $data['reference'];
                # STRIPE-PAYMENT_2afaf8d5-b6bb-404b-bd95-8a5b16afeef2,
                # kindly note that there must be a prefix for a payment reference
                # If no prefix is added to a payment reference, It would fail at this point, because the system would not find the Class
                # A new Payment prefix must be defined as a Class in the directory PaymentReferences and must extend PaymentReferenceAbstract
                $this->handleReferenceImplementation($data);
                # send HTTP OK
                http_response_code(200);
            }

        } catch (\Exception $exception) { Log::error($exception); }

    }
    public function handleReferenceImplementation(array $payload): void
    {
        try {
        } catch (\Exception $exception) { Log::error($exception); }

    }
}
