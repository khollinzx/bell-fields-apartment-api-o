<?php

namespace App\DTOs\ApartmentDto;

class ApartmentDto
{
    /**
     * @param string $name
     * @param int $guest_capacity
     * @param string $description
     * @param int $price
     * @param string $address
     * @param int $no_of_bedroom
     * @param int $no_of_bathroom
     * @param bool $has_laundry
     * @param bool $has_gym
     * @param bool $has_air_conditioning
     * @param bool $has_wifi
     * @param bool $has_kitchen
     * @param bool $has_parking_space
     * @param bool $has_swimming_pool
     * @param bool $has_lounge
     * @param bool $has_security
     */
    public function __construct(
        public string $name,
        public int $guest_capacity,
        public string $description,
        public int $price,
        public string $address,
        public int $no_of_bedroom,
        public int $no_of_bathroom,
        public bool $has_laundry,
        public bool $has_gym,
        public bool $has_air_conditioning,
        public bool $has_wifi,
        public bool $has_kitchen,
        public bool $has_parking_space,
        public bool $has_swimming_pool,
        public bool $has_lounge,
        public bool $has_security,
    ) { }

    /**
     * @param string $name
     * @param int $guest_capacity
     * @param string $description
     * @param int $price
     * @param string $address
     * @return self
     */
    public static function createApartmentDto(
        string $name,
        int $guest_capacity,
        string $description,
        int $price,
        string $address,
        int $no_of_bedroom,
        int $no_of_bathroom,
        bool $has_laundry,
        bool $has_gym,
        bool $has_air_conditioning,
        bool $has_wifi,
        bool $has_kitchen,
        bool $has_parking_space,
        bool $has_swimming_pool,
        bool $has_lounge,
        bool $has_security,
    ): self
    {
        return new self(
            $name,
            $guest_capacity,
            $description,
            $price,
            $address,
            $no_of_bedroom,
            $no_of_bathroom,
            $has_laundry,
            $has_gym,
            $has_air_conditioning,
            $has_wifi,
            $has_kitchen,
            $has_parking_space,
            $has_swimming_pool,
            $has_lounge,
            $has_security,
        );
    }

    /**
     * @param string $name
     * @param int $guest_capacity
     * @param string $description
     * @param int $price
     * @param string $address
     * @param int $no_of_bedroom
     * @param int $no_of_bathroom
     * @param bool $has_laundry
     * @param bool $has_gym
     * @param bool $has_air_conditioning
     * @param bool $has_wifi
     * @param bool $has_kitchen
     * @param bool $has_parking_space
     * @param bool $has_swimming_pool
     * @param bool $has_lounge
     * @param bool $has_security
     * @return self
     */
    public static function updateApartmentDto(
        string $name,
        int $guest_capacity,
        string $description,
        int $price,
        string $address,
        int $no_of_bedroom,
        int $no_of_bathroom,
        bool $has_laundry,
        bool $has_gym,
        bool $has_air_conditioning,
        bool $has_wifi,
        bool $has_kitchen,
        bool $has_parking_space,
        bool $has_swimming_pool,
        bool $has_lounge,
        bool $has_security,
    ): self
    {
        return new self(
            $name,
            $guest_capacity,
            $description,
            $price,
            $address,
            $no_of_bedroom,
            $no_of_bathroom,
            $has_laundry,
            $has_gym,
            $has_air_conditioning,
            $has_wifi,
            $has_kitchen,
            $has_parking_space,
            $has_swimming_pool,
            $has_lounge,
            $has_security,
        );
    }
}
