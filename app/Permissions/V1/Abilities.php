<?php

namespace App\Permissions\V1;

use App\Models\User;

final class Abilities
{
    // Coffee permissions
    public const CreateCoffee = 'coffee:create';
    public const CreateOwnCoffee = 'coffee:own:create';

    public const UpdateCoffee = 'coffee:update';
    public const UpdateOwnCoffee = 'coffee:own:update';

    public const ReplaceCoffee = 'coffee:replace';

    public const DeleteCoffee = 'coffee:delete';
    public const DeleteOwnCoffee = 'coffee:own:delete';

    // User management permissions
    public const CreateUser = 'user:create';
    public const UpdateUser = 'user:update';
    public const ReplaceUser = 'user:replace';
    public const DeleteUser = 'user:delete';

    public static function getAbilities(User $user): array
    {
        // Managers can manage all coffee records and users
        if ($user->is_manager) {
    return [
        self::CreateCoffee,
        self::UpdateCoffee,
        self::ReplaceCoffee,
        self::DeleteCoffee,
        self::CreateUser,
        self::UpdateUser,
        self::ReplaceUser,
        self::DeleteUser,
    ];
}

        // Regular users can manage their own coffee records
        return [
            self::CreateOwnCoffee,
            self::UpdateOwnCoffee,
            self::DeleteOwnCoffee,
        ];
    }
}
