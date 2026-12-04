<?php

namespace App\Dto;

use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Validator\Constraints as Assert;

class CreateMemberInput
{
    #[Assert\NotBlank()]
    #[Argument]
    public string $username;
    #[Argument(description: 'Required member address')]
    public string $address;
}

