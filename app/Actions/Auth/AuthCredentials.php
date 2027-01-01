<?php

namespace App\Actions\Auth;

use InvalidArgumentException;

final class AuthCredentials
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
        public readonly bool $remember = false,
    ) {}

    /**
     * Build credentials from a validated array at the request boundary.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        if (! isset($data['email'], $data['password'])) {
            throw new InvalidArgumentException('Email and password are required.');
        }

        return new self(
            email: (string) $data['email'],
            password: (string) $data['password'],
            remember: (bool) ($data['remember'] ?? false),
        );
    }
}
