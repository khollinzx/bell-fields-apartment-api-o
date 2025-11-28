<?php
namespace App\DTOs\AdminDto;


class NewAdminDto
{
    /**
     * @param string $firstname
     * @param string $lastname
     * @param string $email
     * @param string $phone
     */
    public function __construct(
        public string $firstname,
        public string $lastname,
        public string $email,
        public string $phone,
    ) { }

    /**
     * @param string $firstname
     * @param string $lastname
     * @param string $email
     * @return self
     */
    public static function set_request(string $firstname, string $lastname, string $email, $phone): self
    {
        return new self($firstname ,$lastname , $email, $phone);
    }
}
