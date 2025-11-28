<?php


namespace App\Abstractions\Implementations\PaymentProviders;


use App\Abstractions\AbstractClasses\PaymentProvider;
use App\Helpers\AwsUploadToBucket;
use App\Models\ApartmentBooking;
use App\Models\Refund;
use App\Models\Transaction;
use App\Models\User;
use App\Services\EmailService;
use App\Utils\Constants;
use App\Utils\Utils;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * This handles all the payment flow of Paystack.
 * It extends the service of the Abstract class and implements all the functions of the PaymentGatewayInterface
 * Class Paystack
 * @package App\Abstractions\Implementations\Payments
 */
class FLUTTERWAVEService extends PaymentProvider
{

    public function getUri(): string
    {
        return config('services.flutterwave.base_url');
    }

    public function handleWebhookEvent(array $payload): void
    {
        try {
            Log::alert("Flutterwave-Webhook payment response." . json_encode($payload,JSON_PRETTY_PRINT));
            $data           = $payload['data'];
            $status         = $data['status'];
            # handle the different implementation
            if ($payload['event'] === 'charge.completed') {
                # FLUTTERWAVE|PAYMENT|8746467373838|939399
                # kindly note that there must be a prefix for a payment reference
                # If no prefix is added to a payment reference, It would fail at this point, because the system would not find the Class
                # A new Payment prefix must be defined as a Class in the directory PaymentReferences and must extend PaymentReferenceAbstract
                switch ($status) {
                    case 'successful':
                        $this->handleSuccessfulPayment($data);
                        break;
                    case 'failed':
                        $this->handleFailedPayment($data);
                        break;
                }
                # send HTTP OK
                http_response_code(200);
            }

        } catch (\Exception $exception) { Log::error($exception); }

    }

    /**
     * @param array $payload
     * @return void
     */
    public function handleSuccessfulPayment(array $payload): void
    {
        try {
            if ($payload['status'] === "successful") {
                /** @var Transaction $transaction */
                $transaction = Transaction::repo()->findSingleByWhereClause(['reference_no' => $payload['tx_ref']], ['*'], (new Transaction())->relationships);
                if($transaction && (int) $transaction->amount == $payload['amount']) {
                    ApartmentBooking::repo()->updateByIdAndGetBackRecord($transaction->booking_id, [
                        'status' => Constants::BOOKED,
                    ]);
                    Transaction::repo()->updateByIdAndGetBackRecord($transaction->id, [
                        'status' => Constants::SUCCESSFUL,
                    ]);
                    DB::transaction(function () use ($transaction) {
                        Utils::performPdfandEmailNotification($transaction);
                    });
                }
            }
        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     * @param array $payload
     * @return void
     */
    public function handleFailedPayment(array $payload): void
    {
        try {
            /** @var Transaction $transaction */
            $transaction = Transaction::repo()->findSingleByWhereClause(['reference_no' => $payload['tx_ref']], ['*'], (new Transaction())->relationships);
            if($transaction) {
                ApartmentBooking::repo()->updateById($transaction->booking_id, [
                    'status' => Constants::FAILED,
                ]);
                Transaction::repo()->updateById($transaction->id, [
                    'status' => strtoupper($payload['status']),
                ]);
                DB::transaction(function () use ($transaction) {
                    Utils::sendFailedBookingMail($transaction);
                });
            }
        } catch (\Exception $exception) { Log::error($exception); }
    }

    public function performTransaction(Transaction $transaction, User $user): array
    {
        try {
            $payload = [
                "amount" => (int)$transaction->amount,
                "customer" => [
                    "name" => "{$user->first_name} {$user->last_name}",
                    "email" => $user->email,
                    "phone_number" => $user->phone,
                ],
                "tx_ref" => $transaction->reference_no,
                "currency" => "NGN",
                "redirect_url" => "https://www.bellfieldsapartments.africa",
            ];
            $response = Http::withHeaders([...$this->getHeaders(), 'Authorization' => 'Bearer ' . config('services.flutterwave.secret_key')])
                ->post($this->getUri() . "/v3/payments", $payload)
                ->json();
            Log::info(json_encode($response, JSON_PRETTY_PRINT));
            if (isset($response['status']) && $response['status'] !== 'success')
                return $this->transformFailedResponse($response);

            return $this->transformResponse($response);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->transformFailedResponse();
        }
    }

    /**
     * @param array $response
     * @return array
     */
    public function transformFailedResponse(array $response = []): array
    {
        return [
            "status" => false,
            "message" => $response['message'] ?? "Sorry!, your request can not be processed at this time. Please kindly try again later.",
        ];
    }

    /**
     * @param array $response
     * @return array
     */
    public function transformResponse(array $response = []): array
    {
        return [
            "status" => true,
            "message" => $response['message'] ?? "Data was successfully retrieved.",
            "link" => $response['data']['link'],
        ];
    }

    public function makeDisbursement(Refund $refund): void
    {
        $payload = [
            'account_bank' => $refund->bank->code,
            'account_number' => $refund->account_number,
            'amount' => $refund->refundable_amount,
            'beneficiary_name' => $refund->account_number,
            'currency' => 'NGN',
            'narration' => $refund->reason
        ];
        $response = Http::withHeaders([...$this->getHeaders(), 'Authorization' => 'Bearer ' . config('services.flutterwave.secret_key')])
            ->post($this->getUri() . "/v3/transfers", $payload)
            ->json();
        Log::info(json_encode($response, JSON_PRETTY_PRINT));
        (isset($response['status']) && $response['status'] !== 'success')
            ? Refund::repo()->updateByIdAndGetBackRecord($refund->id, ['status' => Constants::FAILED])
            : Refund::repo()->updateByIdAndGetBackRecord($refund->id, ['status' => Utils::setStatus($response['data']['status'])]);
    }
}
