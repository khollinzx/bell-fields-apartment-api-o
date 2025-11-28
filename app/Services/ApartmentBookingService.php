<?php

namespace App\Services;

use App\Abstractions\Implementations\PaymentProviders\PAYSTACKService;
use App\DTOs\ApartmentBookingDto\BookApartmentDto;
use App\Enums\ServiceResponseMessage;
use App\Helpers\AwsUploadToBucket;
use App\Helpers\GenericServiceResponse;
use App\Models\Admin;
use App\Models\Agent;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Models\BookingCampaign;
use App\Models\BookingCampaignDetail;
use App\Models\Cancellation;
use App\Models\PaymentProvider;
use App\Models\Refund;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserEmergencyContact;
use App\Utils\Constants;
use App\Utils\Utils;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class ApartmentBookingService
{
    protected GenericServiceResponse $response;
    public function __construct()
    {
        $this->response = new GenericServiceResponse(false, ServiceResponseMessage::ERROR_OCCURRED);
    }

    /**
     * this performs the creation of new roles
     *
     * @param Request $request
     * @param string $uuid
     * @return GenericServiceResponse
     */
    public function getBookingSummary(Request $request, string $uuid): GenericServiceResponse
    {
        try {
            if(is_null($request->check_in) || is_null($request->check_out)) {
                $this->response->message = ServiceResponseMessage::NO_CHECKIN_AND_CHECKOUT_DATE_PASSED;
                return $this->response;
            }
            /** @var Apartment $apartment */
            $apartment = Apartment::repo()->findSingleByWhereClause(['uuid' => $uuid]);
            if (! $apartment) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }

            $result = $this->calculateBookingAmount($apartment, $request->check_in, $request->check_out);

            $duration = $result['duration'];
            $price = $result['amount'];
            $service_fee = $result['caution'];

            $data = [
                'apartment' => $apartment,
                'nights' => $duration,
                'price' => number_format($price, 2),
                'service_fee' => number_format($service_fee, 2),
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'total' => number_format(($service_fee + $price),2),
            ];

            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::DATA_RETRIEVED;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * this performs the creation of new roles
     *
     * @param BookApartmentDto $dto
     * @return GenericServiceResponse
     */
    public function bookApartment(BookApartmentDto $dto): GenericServiceResponse
    {
        try {
            /** @var Apartment $apartment */
            $apartment = Apartment::repo()->findSingleByWhereClause(['uuid' => $dto->apartment_uuid]);
            if (! $apartment) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }

            if ($dto->no_of_guest > $apartment->guest_capacity) {
                $this->response->message = "Sorry!, the selected apartment is a {$apartment->guest_capacity} guest(s) capacity.";
                return $this->response;
            }
            /** @var PaymentProvider $payment_provider */
            $payment_provider = PaymentProvider::repo()->findSingleByWhereClause(['id' => $dto->payment_provider_id, 'is_active' => 1]);
            if (! $payment_provider) {
                $this->response->message = "Sorry!, the payment provider selected is not available at the time, kindly select another payment provider.";
                return $this->response;
            }

            /** @var User $user */
            $user = User::repo()->findSingleByWhereClause(['email' => $dto->email]);
            if(!$user) {
                $user = User::repo()->createModel([
                    'first_name' => $dto->first_name,
                    'last_name' => $dto->last_name,
                    'email' => $dto->email,
                    'address' => $dto->address,
                    'phone' => $dto->phone
                ]);
            }

            $existingBooking = ApartmentBooking::where('apartment_id', $apartment->id)
                ->where('user_id', $user->id)
                ->where('check_in', $dto->check_in)
                ->where('check_out', $dto->check_out)
                ->whereIn('status', [Constants::PENDING])
//                ->where('created_at', '>=', now()->subMinutes(15))
                ->latest()
                ->first();

            $result = $this->calculateBookingAmount($apartment, $dto->check_in, $dto->check_out);

            $duration = $result['duration'];
            $price = $result['amount'];
            $service_fee = $result['caution'];
            $apartment_price = $result['apartment_price'];

            if ($existingBooking) {
                $existingTransaction = Transaction::where('booking_id', $existingBooking->id)->first();
                if ($existingTransaction) {
                    $booking = ApartmentBooking::repo()->updateByIdAndGetBackRecord($existingBooking->id, [
                        "check_in" => $dto->check_in,
                        "check_out" => $dto->check_out,
                        "amount" => $price,
                        "service_charge_fee" => $service_fee,
                        "total_price" => ($service_fee + $price),
                        "duration" => $duration,
                        "apartment_amount" => $apartment_price,
                    ]);
                    $existingTransaction = Transaction::repo()->updateByIdAndGetBackRecord($existingTransaction->id,
                        [
                            'reference_no' => Utils::makeTransactionReferenceNumber($payment_provider->class,false),
                            "provider" => $payment_provider->class,
                            "payment_provider_id" => $payment_provider->id,
                            "amount" => $booking->total_price,
                        ]);
                    Log::error(json_encode($existingTransaction, JSON_PRETTY_PRINT));
                    $provider = (new PaymentGatewayService())->getProvider($payment_provider->class);
                    $service = $provider?->performTransaction($existingTransaction, $user);
                    if (!$service['status']) {
                        $this->response->message = $service['message'];
                        return $this->response;
                    }

                    $data =  [
                        'check_out_url' => $service['link'],
                        'transaction' => $existingTransaction,
                        'booking' => $existingBooking,
                        'apartment' => $apartment,
                        'user' => $user
                    ];
                }
            } else {
                $apartment_booking = ApartmentBooking::where(['apartment_id' => $apartment->id])
                    ->where('check_in', '<', $dto->check_out)
                    ->where('check_out', '>', $dto->check_in)
//                    ->whereIn('status', [Constants::PENDING, Constants::BOOKED]) // consider only active bookings
                    ->lockForUpdate()
                    ->first();

                if ($apartment_booking && $apartment_booking->status === Constants::BOOKED) {
                    $this->response->message = "Sorry!, the apartment is already booked for the selected dates.";
                    return $this->response;
                }

                if ($apartment_booking && $apartment_booking->status === Constants::PENDING && $apartment_booking->user_id !== $user->id) {
                    $this->response->message = "Sorry!, this apartment is already in a booking state for the following dates {$apartment_booking->check_in} - {$apartment_booking->check_out}.";
                    return $this->response;
                }

                $data = DB::transaction(function () use ($payment_provider, $duration, $user, $apartment, $service_fee, $price, $dto) {
                    if(!is_null($dto->agent_referral_code)) {
                        $agent = Agent::repo()->findSingleByWhereClause(['referral_code' => $dto->agent_referral_code]);
                    }
                    $booking = ApartmentBooking::repo()->createModel([
                        "apartment_id" => $apartment->id,
                        "user_id" => $user->id,
                        "no_of_guest" => $dto->no_of_guest,
                        "apartment_amount" => $apartment->price,
                        "check_in" => $dto->check_in,
                        "check_out" => $dto->check_out,
                        "amount" => $price,
                        "service_charge_fee" => $service_fee,
                        "total_price" => ($service_fee + $price),
                        "duration" => $duration,
                        "agent_id" => $agent->id ?? null,
                    ]);

                    $transaction = Transaction::repo()->createModel([
                        "booking_id" => $booking->id,
                        "apartment_id" => $apartment->id,
                        "user_id" => $user->id,
                        "reference_no" => Utils::makeTransactionReferenceNumber($payment_provider->class, false),
                        "invoice_no" => Utils::generateRandomNumbers(),
                        "provider" => $payment_provider->class,
                        "payment_provider_id" => $payment_provider->id,
                        "amount" => $booking->total_price,
                    ]);

                    UserEmergencyContact::repo()->createModel([
                        "booking_id" => $booking->id,
                        "apartment_id" => $apartment->id,
                        "user_id" => $user->id,
                        "document" => $dto->document,
                        "emergency_name" => $dto->emergency_name,
                        "emergency_phone" => $dto->emergency_phone,
                        "agent_referral_code" => $dto->agent_referral_code ?? null
                    ]);

                    $provider = (new PaymentGatewayService())->getProvider($payment_provider->class);
                    $service = $provider?->performTransaction($transaction, $user);

                    if (!$service['status']) {
                        $this->response->message = $service['message'];
                        return $this->response;
                    }

                    return [
                        'check_out_url' => $service['link'],
                        'transaction' => $transaction,
                        'booking' => $booking,
                        'apartment' => $apartment,
                        'user' => $user
                    ];
                });
            }

            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::DATA_RETRIEVED;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * this performs the creation of new roles
     *
     * @param BookApartmentDto $dto
     * @param Admin|Authenticatable $admin
     * @return GenericServiceResponse
     */
    public function bookApartmentThroughAdmin(BookApartmentDto $dto, Admin|Authenticatable $admin): GenericServiceResponse
    {
        try {
            /** @var Apartment $apartment */
            $apartment = Apartment::repo()->findSingleByWhereClause(['uuid' => $dto->apartment_uuid]);
            if (! $apartment) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
            /** @var PaymentProvider $payment_provider */
            $payment_provider = PaymentProvider::repo()->findSingleByWhereClause(['id' => $dto->payment_provider_id, 'is_active' => 1]);
            if (! $payment_provider) {
                $this->response->message = "Sorry!, the payment provider selected is not available at the time, kindly select another payment provider.";
                return $this->response;
            }
            /** @var Apartment $apartment */
            $apartment = Apartment::repo()->findSingleByWhereClause(['uuid' => $dto->apartment_uuid]);
            if ($dto->no_of_guest > $apartment->guest_capacity) {
                $this->response->message = "Sorry!, the selected apartment is a {$apartment->guest_capacity} guest(s) capacity.";
                return $this->response;
            }

            /** @var User $user */
            $user = User::repo()->findSingleByWhereClause(['email' => $dto->email]);
            if(!$user) {
                $user = User::repo()->createModel([
                    'first_name' => $dto->first_name,
                    'last_name' => $dto->last_name,
                    'email' => $dto->email,
                    'address' => $dto->address,
                    'phone' => $dto->phone
                ]);
            }

            $existingBooking = ApartmentBooking::where('apartment_id', $apartment->id)
                ->where('user_id', $user->id)
                ->where('check_in', $dto->check_in)
                ->where('check_out', $dto->check_out)
                ->whereIn('status', [Constants::PENDING])
//                ->where('created_at', '>=', now()->subMinutes(15))
                ->latest()
                ->first();




            $duration = Carbon::parse($dto->check_in)->diffInDays($dto->check_out);
            $price = $apartment->price * $duration;
            $service_fee = $apartment->caution_fee;

            if ($existingBooking) {
                $existingTransaction = Transaction::where('booking_id', $existingBooking->id)->first();
                if ($existingTransaction) {
                    $existingBooking = ApartmentBooking::repo()->updateByIdAndGetBackRecord($existingBooking->id, ["initiator_id" => $admin->id]);

                    $booking = ApartmentBooking::repo()->updateByIdAndGetBackRecord($existingBooking->id, [
                        "check_in" => $dto->check_in,
                        "check_out" => $dto->check_out,
                        "amount" => $price,
                        "service_charge_fee" => $service_fee,
                        "total_price" => ($service_fee + $price),
                        "duration" => $duration,
                    ]);
                    $existingTransaction = Transaction::repo()->updateByIdAndGetBackRecord($existingTransaction->id,
                        [
                            'reference_no' => Utils::makeTransactionReferenceNumber($payment_provider->class,false),
                            "provider" => $payment_provider->class,
                            "payment_provider_id" => $payment_provider->id,
                            "amount" => $booking->total_price,
                        ]);
                    Log::error(json_encode($existingTransaction, JSON_PRETTY_PRINT));
                    $provider = (new PaymentGatewayService())->getProvider($payment_provider->class);
                    $service = $provider?->performTransaction($existingTransaction, $user);
                    if (!$service['status']) {
                        $this->response->message = $service['message'];
                        return $this->response;
                    }

                    $existingTransaction = Transaction::repo()->updateByIdAndGetBackRecord($existingTransaction->id, ['payment_link' => $service['link']]);
                    $data =  [
                        'check_out_url' => $service['link'],
                        'transaction' => $existingTransaction,
                        'booking' => $existingBooking,
                        'apartment' => $apartment,
                        'user' => $user
                    ];
                }
            } else {
                $apartment_booking = ApartmentBooking::where(['apartment_id' => $apartment->id])
                    ->where('check_in', '<', $dto->check_out)
                    ->where('check_out', '>', $dto->check_in)
//                    ->whereIn('status', [Constants::PENDING, Constants::BOOKED]) // consider only active bookings
                    ->lockForUpdate()
                    ->first();

                if ($apartment_booking && $apartment_booking->status === Constants::BOOKED) {
                    $this->response->message = "Sorry!, the apartment is already booked for the selected dates.";
                    return $this->response;
                }

                if ($apartment_booking && $apartment_booking->status === Constants::PENDING && $apartment_booking->user_id !== $user->id) {
                    $this->response->message = "Sorry!, this apartment is already in a booking state for the following dates {$apartment_booking->check_in} - {$apartment_booking->check_out}.";
                    return $this->response;
                }

                $duration = Carbon::parse($dto->check_in)->diffInDays($dto->check_out);
                $price = $apartment->price * $duration;
                $service_fee = $apartment->caution_fee;

                $data = DB::transaction(function () use ($payment_provider, $duration, $user, $apartment, $service_fee, $price, $dto, $admin) {
                    $booking = ApartmentBooking::repo()->createModel([
                        "apartment_id" => $apartment->id,
                        "user_id" => $user->id,
                        "check_in" => $dto->check_in,
                        "check_out" => $dto->check_out,
                        "no_of_guest" => $dto->no_of_guest,
                        "apartment_amount" => $apartment->price,
                        "amount" => $price,
                        "service_charge_fee" => $service_fee,
                        "total_price" => ($service_fee + $price),
                        "duration" => $duration,
                        "initiator_id" => $admin->id,
                    ]);

                    $transaction = Transaction::repo()->createModel([
                        "booking_id" => $booking->id,
                        "apartment_id" => $apartment->id,
                        "user_id" => $user->id,
                        "reference_no" => Utils::makeTransactionReferenceNumber($payment_provider->class, false),
                        "invoice_no" => Utils::generateRandomNumbers(),
                        "provider" => $payment_provider->class,
                        "payment_provider_id" => $payment_provider->id,
                        "amount" => $booking->total_price,
                    ]);

                    UserEmergencyContact::repo()->createModel([
                        "booking_id" => $booking->id,
                        "apartment_id" => $apartment->id,
                        "user_id" => $user->id,
                        "document" => $dto->document,
                        "emergency_name" => $dto->emergency_name,
                        "emergency_phone" => $dto->emergency_phone,
                        "agent_referral_code" => $dto->agent_referral_code
                    ]);

                    $provider = (new PaymentGatewayService())->getProvider($payment_provider->class);
                    $service = $provider?->performTransaction($transaction, $user);

                    if (!$service['status']) {
                        $this->response->message = $service['message'];
                        return $this->response;
                    }

                    $transaction = Transaction::repo()->updateByIdAndGetBackRecord($transaction->id,['payment_link' => $service['link']]);
                    return [
                        'check_out_url' => $service['link'],
                        'transaction' => $transaction,
                        'booking' => $booking,
                        'apartment' => $apartment,
                        'user' => $user
                    ];
                });
            }

            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::DATA_RETRIEVED;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * @param int $booking_id
     * @param array $validated
     * @param Admin|Authenticatable $admin
     * @return GenericServiceResponse
     */
    public function regeneratePaymentLnk(int $booking_id, array $validated, Admin|Authenticatable $admin): GenericServiceResponse
    {
        try {
            /** @var ApartmentBooking $booking */
            $booking = ApartmentBooking::repo()->findSingleByWhereClause(['id' => $booking_id]);

            /** @var Apartment $apartment */
            $apartment = Apartment::repo()->findSingleByWhereClause(['id' => $booking->apartment_id]);

            /** @var PaymentProvider $payment_provider */
            $payment_provider = PaymentProvider::repo()->findSingleByWhereClause(['id' => $validated['payment_provider_id'], 'is_active' => 1]);
            if (! $payment_provider) {
                $this->response->message = "Sorry!, the payment provider selected is not available at the time, kindly select another payment provider.";
                return $this->response;
            }

            /** @var Transaction $transaction */
            $transaction = Transaction::repo()->findSingleByWhereClause(['booking_id' => $booking->id]);
            if(!$transaction) {
                $transaction = Transaction::repo()->createModel([
                    "booking_id" => $booking->id,
                    "apartment_id" => $apartment->id,
                    "user_id" => $booking->user_id,
                    "reference_no" => Utils::makeTransactionReferenceNumber($payment_provider->class, false),
                    "invoice_no" => Utils::generateRandomNumbers(),
                    "provider" => $payment_provider->class,
                    "payment_provider_id" => $payment_provider->id,
                    "amount" => $booking->total_price,
                ]);
            }

            $apartment_booking = ApartmentBooking::where(['apartment_id' => $apartment->id])
                ->where('check_in', '<', $validated['check_out'])
                ->where('check_out', '>', $validated['check_in'])
                ->lockForUpdate()
                ->first();

            if ($apartment_booking && $apartment_booking->status === Constants::BOOKED) {
                $this->response->message = "Sorry!, the apartment is already booked for the selected dates.";
                return $this->response;
            }

            if ($apartment_booking && $apartment_booking->status === Constants::PENDING && $apartment_booking->user_id !== $transaction->user->id) {
                $this->response->message = "Sorry!, this apartment is already in a booking state for the following dates {$validated['check_in']} - {$validated['check_out']}.";
                return $this->response;
            }

            $duration = Carbon::parse($validated['check_in'])->diffInDays($validated['check_out']);
            $price = $apartment->price * $duration;
            $service_fee = $apartment->caution_fee;

            /** @var Apartment $booking */
            $booking = ApartmentBooking::repo()->updateByIdAndGetBackRecord($booking->id, [
                "initiator_id" => $admin->id,
                "check_in" => $validated['check_in'],
                "check_out" => $validated['check_out'],
                "amount" => $price,
                "service_charge_fee" => $service_fee,
                "total_price" => ($service_fee + $price),
                "duration" => $duration,
            ]);

            $transaction = Transaction::repo()->updateByIdAndGetBackRecord($transaction->id, [
                'reference_no' => Utils::makeTransactionReferenceNumber($payment_provider->class,false),
                "provider" => $payment_provider->class,
                "payment_provider_id" => $payment_provider->id,
                "amount" => $booking->total_price,
            ]);

            $provider = (new PaymentGatewayService())->getProvider($payment_provider->class);
            $service = $provider?->performTransaction($transaction, $booking->user);
            if (!$service['status']) {
                $this->response->message = $service['message'];
                return $this->response;
            }

            $data =  [
                'check_out_url' => $service['link'],
                'transaction' => $transaction,
                'booking' => $booking,
                'apartment' => $apartment,
                'user' => $booking->user
            ];

            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::DATA_RETRIEVED;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }

    /**
     * Campaign
     * this performs the creation of new roles
     *
     * @param Request $request
     * @return GenericServiceResponse
     */
    public function checkForAvailableApartment(Request $request): GenericServiceResponse
    {
        try {
            $available_apartment = Apartment::with((new Apartment())->relationships)
                ->whereDoesntHave('bookings', function ($query) use ($request) {
                    $query->where(function ($q) use ($request) {
                        $q->where('check_in', '<', $request->check_out)
                            ->where('check_out', '>', $request->check_in)
                            ->whereIn('status', [ Constants::BOOKED, Constants::PENDING]);
                    });
                })->when($request->no_of_guest, function ($query, $no_of_guest) {
                    return $query->where('guest_capacity', '=', $no_of_guest);
                })
                ->get();

            $other_options = Apartment::with((new Apartment())->relationships)
                ->whereDoesntHave('bookings', function ($query) use ($request) {
                    $query->where(function ($q) use ($request) {
                        $q->where('check_in', '<', $request->check_out)
                            ->where('check_out', '>', $request->check_in)
                            ->whereIn('status', [ Constants::BOOKED, Constants::PENDING]);
                    });
                })
                ->get();

            $data = [
                'preferred_choice' => $available_apartment,
                'other_options' => $other_options,
            ];

            $this->response->status = true;
            $this->response->data = $data;
            $this->response->message = ServiceResponseMessage::DATA_RETRIEVED;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }


    /**
     * this performs pulling of role records
     *
     * @param string $default_organization_id
     * @return GenericServiceResponse
     */
    public function fetchAllRoles(string $default_organization_id): GenericServiceResponse
    {
        $response = new GenericServiceResponse(false, ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD);
        try {
            $data = ApartmentBooking::repo()->fetchRoles($default_organization_id);
            if (! $data) return $response;
            $response->status = true;
            $response->data = $data;
            $response->message = ServiceResponseMessage::RETRIEVED_DATA_SUCCESSFULLY;
            return $response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $response;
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
            $data = ApartmentBooking::repo()->findSingleByWhereClause(['id' => $value]);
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
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function generatePaymentLink(string|int $value): GenericServiceResponse
    {
        try {
            $data = ApartmentBooking::repo()->findSingleByWhereClause(['id' => $value]);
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
     * @return GenericServiceResponse
     */
    public function fetchRecordsByGroup(): GenericServiceResponse
    {
        try {
            $data = ApartmentBooking::repo()->fetchRecordsByGroup();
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
     * @param ApartmentBooking $booking
     * @param Cancellation $cancellation
     * @return array
     */
    public function cancellationFee(ApartmentBooking $booking, Cancellation $cancellation): array
    {
        $percentage = $cancellation->percentage / 100;
        $cancellation_fee_charge = $booking->amount * $percentage;
        $refundable_amount = $booking->amount - $cancellation_fee_charge;
        $result = [
            'cancellation_fee' => $cancellation_fee_charge,
            'refundable_amount' => $refundable_amount + $booking->service_charge_fee,
        ];
        Log::error(json_encode($result, JSON_PRETTY_PRINT));
        return $result;

    }

    /**
     * this performs pulling of role records
     *
     * @param string|int $booking_id
     * @param array $validated
     * @param Authenticatable|Admin $admin
     * @return GenericServiceResponse
     */
    public function cancelBooking(string|int $booking_id, array $validated, Authenticatable|Admin $admin): GenericServiceResponse
    {
        try {
            /** @var ApartmentBooking $booking */
            $booking = ApartmentBooking::repo()->findSingleByWhereClause(['id' => $booking_id]);
            /** @var Cancellation $cancellation */
            $cancellation = Cancellation::repo()->findSingleByWhereClause(['id' => $validated['cancellation_id']]);
            if (! $booking) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            }
            if (in_array($booking->status, [Constants::CANCELLED, Constants::PENDING, Constants::COMPLETED])) {
                $this->response->message = ServiceResponseMessage::CANT_CANCEL_AGAIN;
                return $this->response;
            }
            $data = ApartmentBooking::repo()->updateByIdAndGetBackRecord($booking->id, [
                'status' => Constants::CANCELLED,
                'cancellation_by' => $admin->id,
                'cancellation_id' => $cancellation->id
            ]);
            $transaction = Transaction::repo()->findSingleByWhereClause(['booking_id' => $data->id]);
            $result = $this->cancellationFee($booking, $cancellation);
            Refund::repo()->createModel([
                'reference_no' => Utils::makeTransactionReferenceNumberForRefunds($transaction->provider),
                'booking_id' => $booking_id,
                'apartment_id' => $booking->apartment_id,
                'payment_provider_id' => $transaction->payment_provider_id,
                'reason' => $validated['reason'],
                'cancellation_change' => $result['cancellation_fee'],
                'refundable_amount' => $result['refundable_amount'],
            ]);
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
     * @param Apartment $apartment
     * @param string $checkIn
     * @param string $checkOut
     * @return array
     */
    public function calculateBookingAmount( Apartment $apartment, string $checkIn, string $checkOut): array
    {
        $campaign = BookingCampaign::repo()->findSingleByWhereClause(['is_active' => 1]);

        $checkIn = Carbon::parse($checkIn);
        $checkOut = Carbon::parse($checkOut);
        // Total booking days
        $totalDays = $checkIn->diffInDays($checkOut);

        if ($campaign) {
            $campaign_detail = BookingCampaignDetail::repo()->findSingleByWhereClause(['apartment_id' => $apartment->id, 'booking_campaign_id' => $campaign->id]);
            if($campaign_detail) {
                $campaignStart = Carbon::parse($campaign->start_date);
                $campaignEnd = Carbon::parse($campaign->end_date);
                $promoPrice = $campaign_detail->price;

                // No overlap at all
                if ($checkOut <= $campaignStart || $checkIn >= $campaignEnd) {
                    $totalAmount = $totalDays * $apartment->price;
                    return ['duration' => $totalDays, 'caution' => $apartment->caution_fee, 'amount' => round($totalAmount, 2)];
                }

                // Determine the overlapping period between booking and campaign
                $overlapStart = $checkIn->greaterThan($campaignStart) ? $checkIn : $campaignStart;
                $overlapEnd = $checkOut->lessThan($campaignEnd) ? $checkOut : $campaignEnd;

                // Days within the campaign
                $promoDays = max(0, $overlapStart->diffInDays($overlapEnd));

                // Days before or after the campaign
                $normalDays = $totalDays - $promoDays;

                // Calculate final total
                $totalAmount = ($promoDays * $promoPrice) + ($normalDays * $apartment->price);

                return ['apartment_price' => $promoPrice, 'duration' => $totalDays, 'caution' => $campaign_detail->caution_fee, 'amount' => round($totalAmount, 2)];
            }

            $totalAmount = $apartment->price * $totalDays;
            return ['apartment_price' => $apartment->price, 'duration' => $totalDays, 'caution' => $apartment->caution_fee, 'amount' => round($totalAmount, 2)];

        } else {
            $totalAmount = $apartment->price * $totalDays;
            return ['apartment_price' => $apartment->price, 'duration' => $totalDays, 'caution' => $apartment->caution_fee, 'amount' => round($totalAmount, 2)];
        }
    }
}
