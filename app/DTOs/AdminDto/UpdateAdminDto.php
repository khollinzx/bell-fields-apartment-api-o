<?php
namespace App\DTOs\AdminDto;


class UpdateAdminDto
{
    /**
     * @param string $firstname
     * @param string $lastname
     * @param string $phone
     */
    public function __construct(
        public string $firstname,
        public string $lastname,
        public string $phone,
    ) { }

    /**
     * @param string $firstname
     * @param string $lastname
     * @param $phone
     * @return self
     */
    public static function set_request(string $firstname, string $lastname, $phone): self
    {
        return new self($firstname ,$lastname, $phone);
    }
}
