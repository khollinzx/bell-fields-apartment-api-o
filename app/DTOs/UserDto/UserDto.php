<?php

namespace App\DTOs\UserDto;

class UserDto
{
    /**
     * @param string $first_name
     * @param string $last_name
     * @param string $phone
     * @param string $email
     * @param string $address
     */
    public function __construct(
        public string $first_name,
        public string $last_name,
        public string $phone,
        public string $email,
        public string $address
    ) { }

    /**
     * @param string $first_name
     * @param string $last_name
     * @param string $phone
     * @param string $email
     * @param string $address
     * @return self
     */
    public static function set_request(
        string $first_name,
        string $last_name,
        string $phone,
        string $email,
        string $address
    ): self
    {
        return new self(
            $first_name,
            $last_name,
            $phone,
            $email,
            $address
        );
    }
}
