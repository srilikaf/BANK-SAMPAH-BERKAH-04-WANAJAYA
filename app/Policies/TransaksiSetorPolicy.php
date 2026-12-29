<?php

namespace App\Policies;

use App\Models\User;
use App\Models\TransaksiSetor;
use Illuminate\Auth\Access\HandlesAuthorization;

class TransaksiSetorPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_transaksi::setor');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TransaksiSetor  $transaksiSetor
     * @return bool
     */
    public function view(User $user, TransaksiSetor $transaksiSetor): bool
    {
        return $user->can('view_transaksi::setor');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->can('create_transaksi::setor');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TransaksiSetor  $transaksiSetor
     * @return bool
     */
    public function update(User $user, TransaksiSetor $transaksiSetor): bool
    {
        return $user->can('update_transaksi::setor');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TransaksiSetor  $transaksiSetor
     * @return bool
     */
    public function delete(User $user, TransaksiSetor $transaksiSetor): bool
    {
        return $user->can('delete_transaksi::setor');
    }

    /**
     * Determine whether the user can bulk delete.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_transaksi::setor');
    }

    /**
     * Determine whether the user can permanently delete.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TransaksiSetor  $transaksiSetor
     * @return bool
     */
    public function forceDelete(User $user, TransaksiSetor $transaksiSetor): bool
    {
        return $user->can('force_delete_transaksi::setor');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_transaksi::setor');
    }

    /**
     * Determine whether the user can restore.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TransaksiSetor  $transaksiSetor
     * @return bool
     */
    public function restore(User $user, TransaksiSetor $transaksiSetor): bool
    {
        return $user->can('restore_transaksi::setor');
    }

    /**
     * Determine whether the user can bulk restore.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_transaksi::setor');
    }

    /**
     * Determine whether the user can replicate.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TransaksiSetor  $transaksiSetor
     * @return bool
     */
    public function replicate(User $user, TransaksiSetor $transaksiSetor): bool
    {
        return $user->can('replicate_transaksi::setor');
    }

    /**
     * Determine whether the user can reorder.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_transaksi::setor');
    }

}
