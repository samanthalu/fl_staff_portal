<?php

declare(strict_types=1);

namespace App\Enums;

enum UserType: string
{
    case Admin = 'admin';
    case Staff = 'staff';
    case Intern = 'intern';
    case Guest = 'guest';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Staff => 'Staff',
            self::Intern => 'Intern',
            self::Guest => 'Guest',
        };
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }
}
