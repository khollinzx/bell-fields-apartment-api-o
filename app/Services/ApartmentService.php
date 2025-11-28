<?php

namespace App\Services;

use App\DTOs\ApartmentBookingDto\BookApartmentDto;
use App\DTOs\ApartmentDto\ApartmentDto;
use App\Enums\ServiceResponseMessage;
use App\Helpers\AwsUploadToBucket;
use App\Helpers\CloudinaryService;
use App\Helpers\GenericServiceResponse;
use App\Models\Apartment;
use App\Models\ApartmentBooking;
use App\Models\ApartmentImage;
use App\Models\ApartmentSpecification;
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

class ApartmentService
{
    protected GenericServiceResponse $response;
    public function __construct()
    {
        $this->response = new GenericServiceResponse(false, ServiceResponseMessage::ERROR_OCCURRED);
    }

    /**
     * this performs the creation of new roles
     *
     * @param ApartmentDto $dto
     * @return GenericServiceResponse
     */
    public function create(ApartmentDto $dto, $request): GenericServiceResponse
    {
        try {
            $image = CloudinaryService::uploadFileToCloud($request->cover_image)['secure_url'];
            /** @var Apartment $data */
            $data = Apartment::repo()->createModel([
                'name' => $dto->name,
                'guest_capacity' => $dto->guest_capacity,
                'description' => $dto->description,
                'price' => $dto->price,
                'address' => $dto->address,
                'uuid' => Uuid::uuid4()->toString(),
                'cover_image' => $image,
            ]);

            /** @var ApartmentImage $data */
            ApartmentImage::repo()->createModel([
                'apartment_id' => $data->id,
                'url' => $image,
            ]);

            ApartmentSpecification::repo()->createModel([
                'apartment_id' => $data->id,
                'no_of_bedroom' => $dto->no_of_bedroom,
                'no_of_bathroom' => $dto->no_of_bathroom,
                'no_of_sqft' => 0,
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
     * @param ApartmentDto $dto
     * @param int|string $id
     * @return GenericServiceResponse
     */
    public function update( int|string $id, ApartmentDto $dto): GenericServiceResponse
    {
        try {
            $record = Apartment::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $record) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            /** @var Apartment $data */
            $data = Apartment::repo()->updateByIdAndGetBackRecord($id,[
                'name' => $dto->name,
                'guest_capacity' => $dto->guest_capacity,
                'description' => $dto->description,
                'price' => $dto->price,
                'address' => $dto->address,
            ]);
            $record = ApartmentSpecification::repo()->findSingleByWhereClause(['apartment_id' => $id]);
            /** @var ApartmentSpecification $data */
            ApartmentSpecification::repo()->updateByIdAndGetBackRecord($record->id,[
                'no_of_bedroom' => $dto->no_of_bedroom,
                'no_of_bathroom' => $dto->no_of_bathroom,
                'no_of_sqft' => 0,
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
     * this performs the creation of new roles
     *
     * @param int|string $id
     * @param $request
     * @return GenericServiceResponse
     */
    public function changeCoverImage(int|string $id, $request): GenericServiceResponse
    {
        try {
            $record = Apartment::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $record) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            $image = CloudinaryService::uploadFileToCloud($request->cover_image)['secure_url'];
            /** @var Apartment $data */
            $data = Apartment::repo()->updateByIdAndGetBackRecord($id,[
                'cover_image' => $image,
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
     * this performs the creation of new roles
     *
     * @param Request $request
     * @param string $uuid
     * @return GenericServiceResponse
     */
//    public function getBookingSummary(Request $request, string $uuid): GenericServiceResponse
//    {
//        try {
//            if(is_null($request->check_in) || is_null($request->check_out)) {
//                $this->response->message = ServiceResponseMessage::NO_CHECKIN_AND_CHECKOUT_DATE_PASSED;
//                return $this->response;
//            }
//            /** @var Apartment $apartment */
//            $apartment = Apartment::repo()->findSingleByWhereClause(['uuid' => $uuid]);
//            if (! $apartment) {
//                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
//                return $this->response;
//            }
//
//            $duration = Carbon::parse($request->check_in)->diffInDays($request->check_out);
//            $price = $apartment->price * $duration;
//            $service_fee = $apartment->caution_fee;
//
//            $data = [
//                'apartment' => $apartment,
//                'nights' => $duration,
//                'price' => number_format($price, 2),
//                'service_fee' => number_format($service_fee, 2),
//                'check_in' => $request->check_in,
//                'check_out' => $request->check_out,
//                'total' => number_format(($service_fee + $price),2),
//            ];
//
//            $this->response->status = true;
//            $this->response->data = $data;
//            $this->response->message = ServiceResponseMessage::DATA_RETRIEVED;
//            return $this->response;
//        } catch (\Exception $exception) {
//            Log::error($exception->getMessage());
//            return $this->response;
//        }
//    }

    /**
     * this performs the creation of new roles
     *
     * @param BookApartmentDto $dto
     * @return GenericServiceResponse
     */
//    public function bookApartment(BookApartmentDto $dto): GenericServiceResponse
//    {
//        try {
//            /** @var Apartment $apartment */
//            $apartment = Apartment::repo()->findSingleByWhereClause(['uuid' => $dto->apartment_uuid]);
//            if (! $apartment) {
//                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
//                return $this->response;
//            }
//            /** @var PaymentProvider $payment_provider */
//            $payment_provider = PaymentProvider::repo()->findSingleByWhereClause(['id' => $dto->payment_provider_id, 'is_active' => 1]);
//            if (! $payment_provider) {
//                $this->response->message = "Sorry!, the payment provider selected is not available at the time, kindly select another payment provider.";
//                return $this->response;
//            }
//            /** @var Apartment $apartment */
//            $apartment = Apartment::repo()->findSingleByWhereClause(['uuid' => $dto->apartment_uuid]);
//            if ($dto->no_of_guest > $apartment->guest_capacity) {
//                $this->response->message = "Sorry!, the selected apartment is a {$apartment->guest_capacity} guest(s) capacity.";
//                return $this->response;
//            }
//
//            /** @var User $user */
//            $user = User::repo()->findSingleByWhereClause(['email' => $dto->email, 'phone' => $dto->phone]);
//            if(!$user) {
//                $user = User::repo()->createModel([
//                    'first_name' => $dto->first_name,
//                    'last_name' => $dto->last_name,
//                    'email' => $dto->email,
//                    'address' => $dto->address,
//                    'phone' => $dto->phone
//                ]);
//            }
//
//            $existingBooking = ApartmentBooking::where('apartment_id', $apartment->id)
//                ->where('user_id', $user->id)
//                ->where('check_in', $dto->check_in)
//                ->where('check_out', $dto->check_out)
//                ->whereIn('status', [Constants::PENDING])
////                ->where('created_at', '>=', now()->subMinutes(15))
//                ->latest()
//                ->first();
//
//            if ($existingBooking) {
//                $existingTransaction = Transaction::where('booking_id', $existingBooking->id)->first();
//                if ($existingTransaction) {
//                    $existingTransaction = Transaction::repo()->updateByIdAndGetBackRecord($existingTransaction->id,
//                        [
//                            'reference_no' => Utils::makeTransactionReferenceNumber($payment_provider->class, false),
//                            "provider" => $payment_provider->class,
//                        ]);
//                    Log::error(json_encode($existingTransaction, JSON_PRETTY_PRINT));
//                    $provider = (new PaymentGatewayService())->getProvider($payment_provider->class);
//                    $service = $provider?->performTransaction($existingTransaction, $user);
//                    if (!$service['status']) {
//                        $this->response->message = $service['message'];
//                        return $this->response;
//                    }
//
//                    $data =  [
//                        'check_out_url' => $service['link'],
//                        'transaction' => $existingTransaction,
//                        'booking' => $existingBooking,
//                        'apartment' => $apartment,
//                        'user' => $user
//                    ];
//                }
//            } else {
//                $apartment_booking = ApartmentBooking::where(['apartment_id' => $apartment->id])
//                    ->where('check_in', '<', $dto->check_out)
//                    ->where('check_out', '>', $dto->check_in)
//                    ->whereIn('status', [Constants::PENDING, Constants::BOOKED]) // consider only active bookings
//                    ->lockForUpdate()
//                    ->first();
//
//                if ($apartment_booking) {
//                    $this->response->message = "Sorry!, the apartment is already booked for the selected dates.";
//                    return $this->response;
//                }
//
//                $duration = Carbon::parse($dto->check_in)->diffInDays($dto->check_out);
//                $price = $apartment->price * $duration;
//                $service_fee = $apartment->caution_fee;
//
//                $data = DB::transaction(function () use ($payment_provider, $duration, $user, $apartment, $service_fee, $price, $dto) {
//                    $booking = ApartmentBooking::repo()->createModel([
//                        "apartment_id" => $apartment->id,
//                        "user_id" => $user->id,
//                        "check_in" => $dto->check_in,
//                        "check_out" => $dto->check_out,
//                        "no_of_guest" => $dto->no_of_guest,
//                        "apartment_amount" => $apartment->price,
//                        "amount" => $price,
//                        "service_charge_fee" => $service_fee,
//                        "total_price" => ($service_fee + $price),
//                        "duration" => $duration,
//                    ]);
//
//                    $transaction = Transaction::repo()->createModel([
//                        "booking_id" => $booking->id,
//                        "apartment_id" => $apartment->id,
//                        "user_id" => $user->id,
//                        "reference_no" => Utils::makeTransactionReferenceNumber($payment_provider->class, false),
//                        "invoice_no" => Utils::generateRandomNumbers(),
//                        "provider" => $payment_provider->class,
//                        "amount" => $booking->total_price,
//                    ]);
//
//                    UserEmergencyContact::repo()->createModel([
//                        "booking_id" => $booking->id,
//                        "apartment_id" => $apartment->id,
//                        "user_id" => $user->id,
//                        "document" => $dto->document,
//                        "emergency_name" => $dto->emergency_name,
//                        "emergency_phone" => $dto->emergency_phone,
//                        "agent_referral_code" => $dto->agent_referral_code
//                    ]);
//
//                    $provider = (new PaymentGatewayService())->getProvider($payment_provider->class);
//                    $service = $provider?->performTransaction($transaction, $user);
//
//                    if (!$service['status']) {
//                        $this->response->message = $service['message'];
//                        return $this->response;
//                    }
//
//                    return [
//                        'check_out_url' => $service['link'],
//                        'transaction' => $transaction,
//                        'booking' => $booking,
//                        'apartment' => $apartment,
//                        'user' => $user
//                    ];
//                });
//            }
//
//            $this->response->status = true;
//            $this->response->data = $data;
//            $this->response->message = ServiceResponseMessage::DATA_RETRIEVED;
//            return $this->response;
//        } catch (\Exception $exception) {
//            Log::error($exception->getMessage());
//            return $this->response;
//        }
//    }

    /**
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
     * @param string|int $value
     * @return GenericServiceResponse
     */
    public function findRecord(string|int $value): GenericServiceResponse
    {
        try {
            $data = Apartment::repo()->findSingleByWhereClause(['id' => $value]);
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
            $model = Apartment::repo()->findSingleByWhereClause(['id' => $id]);
            if (! $model) {
                $this->response->message = ServiceResponseMessage::CAN_NOT_RETRIEVE_RECORD;
                return $this->response;
            };
            $this->response->status = true;
            $this->response->data = User::repo()->deleteById($model->id);
            $this->response->message = ServiceResponseMessage::DELETE_SUCCESSFUL;
            return $this->response;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $this->response;
        }
    }
}
