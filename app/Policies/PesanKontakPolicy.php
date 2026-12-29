<?php

namespace App\Policies;

use App\Models\PesanKontak;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class PesanKontakPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_pesan::kontak');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PesanKontak $pesanKontak): bool
    {
        return $user->can('view_pesan::kontak');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_pesan::kontak');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PesanKontak $pesanKontak): bool
    {
        return $user->can('update_pesan::kontak');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PesanKontak $pesanKontak): bool
    {
        return $user->can('delete_pesan::kontak');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PesanKontak $pesanKontak): bool
    {
        return $user->can('restore_pesan::kontak');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PesanKontak $pesanKontak): bool
    {
        return $user->can('force_delete_pesan::kontak');
    }
}