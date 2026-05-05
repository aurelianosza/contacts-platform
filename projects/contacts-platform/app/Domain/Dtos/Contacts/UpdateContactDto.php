<?php

namespace App\Domain\Dtos\Contacts;

class UpdateContactDto
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $contact
    ) {}
}
