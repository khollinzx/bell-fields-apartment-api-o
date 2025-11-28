<?php

namespace App\DTOs\ApartmentBookingDto;

class BookApartmentDto
{
    /**
     * @param string $first_name
     * @param string $last_name
     * @param string $email
     * @param string $phone
     * @param int $payment_provider_id
     * @param string $apartment_uuid
     * @param string $check_in
     * @param string $check_out
     * @param int $no_of_guest
     * @param string $address
     * @param string $document
     * @param string $emergency_name
     * @param string $emergency_phone
     * @param string|null $agent_referral_code
     */
    public function __construct(
        public string $first_name,
        public string $last_name,
        public string $email,
        public string $phone,
        public int $payment_provider_id,
        public string $apartment_uuid,
        public string $check_in,
        public string $check_out,
        public int $no_of_guest,
        public string $address,
        public string $document,
        public string $emergency_name,
        public string $emergency_phone,
        public string|null $agent_referral_code,
    ) { }

    /**
     * @param string $first_name
     * @param string $last_name
     * @param string $email
     * @param string $phone
     * @param int $payment_provider_id
     * @param string $apartment_uuid
     * @param string $check_in
     * @param string $check_out
     * @param string $no_of_guest
     * @param string $address
     * @param string $document
     * @param string $emergency_name
     * @param string $emergency_phone
     * @param string|null $agent_referral_code
     * @return self
     */
    public static function set_request(
        string $first_name,
        string $last_name,
        string $email,
        string $phone,
        int $payment_provider_id,
        string $apartment_uuid,
        string $check_in,
        string $check_out,
        string $no_of_guest,
        string $address,
        string $document,
        string $emergency_name,
        string $emergency_phone,
        string $agent_referral_code = null,
    ): self
    {
        return new self(
            $first_name,
            $last_name,
            $email,
            $phone,
            $payment_provider_id,
            $apartment_uuid ,
            $check_in ,
            $check_out,
            $no_of_guest,
            $address,
            $document,
            $emergency_name,
            $emergency_phone,
            $agent_referral_code
        );
    }
}
