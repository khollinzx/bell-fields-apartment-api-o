<?php
namespace App\DTOs\AdminDto;


class ChangePasswordAdminDto
{
    /**
     * @param string $password
     */
    public function __construct(
        public string $password
    ) { }

    /**
     * @param string $password
     * @return self
     */
    public static function set_request(string $password): self
    {
        return new self($password);
    }
}
