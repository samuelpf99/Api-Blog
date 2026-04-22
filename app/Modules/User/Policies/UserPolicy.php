<?php

namespace App\Modules\User\Policies;

use App\Models\User;
use App\Modules\User\Enums\UserRole;
use Illuminate\Auth\Access\HandlesAuthorization;

// class UserPolicy
// {
//     use HandlesAuthorization;
//     /**
//      * Determine whether the user can view any models.
//      */
//     public function getAll(User $user): bool
//     {
//         return $user->hasRole(UserRole::admin());
//     }

//     /**
//      * Determine whether the user can view the model.
//      */
//     public function get(User $user, User $model): bool
//     {
//         return true;
//     }

//     /**
//      * Determine whether the user can create models.
//      */
//     public function create(User $user): bool
//     {
//         return true;
//     }

//     /**
//      * Determine whether the user can update the model.
//      */
//     public function update(User $user, User $model): bool
//     {
//         return true;
//     }

//     /**
//      * Determine whether the user can delete the model.
//      */
//     public function delete(User $user, User $model): bool
//     {
//         return true;
//     }
// }
