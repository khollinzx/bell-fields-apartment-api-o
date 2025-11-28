<?php

namespace App\DTOs\ApartmentImageDto;

class ApartmentImageDto
{
    /**
     * @param string $url
     */
    public function __construct(
        public string $url
    ) { }

    /**
     * @param string $url
     * @return self
     */
    public static function createDto(
        string $url
    ): self
    {
        return new self(
            $url
        );
    }

    /**
     * @param string $url
     * @return self
     */
    public static function updateDto(
        string $url
    ): self
    {
        return new self(
            $url
        );
    }
}
