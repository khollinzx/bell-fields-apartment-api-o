<?php

namespace App\DTOs\ApartmentSpecificationDto;

class ApartmentSpecificationDto
{
    /**
     * @param int $no_of_bedroom
     * @param int $no_of_bathroom
     * @param float $no_of_sqft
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
        public int $no_of_bedroom,
        public int $no_of_bathroom,
        public float $no_of_sqft,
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
     * @param int $no_of_bedroom
     * @param int $no_of_bathroom
     * @param float $no_of_sqft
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
    public static function createDto(
        int $no_of_bedroom,
        int $no_of_bathroom,
        float $no_of_sqft,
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
            $no_of_bedroom,
            $no_of_bathroom,
            $no_of_sqft,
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
     * @param int $no_of_bedroom
     * @param int $no_of_bathroom
     * @param float $no_of_sqft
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
    public static function updateDto(
        int $no_of_bedroom,
        int $no_of_bathroom,
        float $no_of_sqft,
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
            $no_of_bedroom,
            $no_of_bathroom,
            $no_of_sqft,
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
