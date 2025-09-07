<?php

namespace App\Policies;

use App\Models\FuelTransaction;
use App\Models\User;

class FuelTransactionPolicy
{
    /**
     * Can the user list transactions?
     * - Creators can list their own
     * - Approver roles & admin can list all
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['user','supervisor','director','accounts','admin']);
    }

    /**
     * View a specific transaction:
     * - Creator can view own
     * - Approver roles & admin can view any
     */
    public function view(User $user, FuelTransaction $tx): bool
    {
        return $tx->submitted_by === $user->id
            || in_array($user->role, ['supervisor','director','accounts','admin']);
    }

    /**
     * Create is allowed for normal users (and admin).
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['user','admin']);
    }

    /**
     * Update/edit is only for the creator while still editable:
     * - status in draft/submitted
     * - no approvals stamped yet
     */
    public function update(User $user, FuelTransaction $tx): bool
    {
        return $tx->submitted_by === $user->id
            && in_array($tx->status, ['draft','submitted'])
            && is_null($tx->supervisor_at)
            && is_null($tx->director_at);
    }

    /**
     * Deleting transactions:
     * - Creator can delete only while draft (optional rule)
     * - Admin can delete anytime
     */
    public function delete(User $user, FuelTransaction $tx): bool
    {
        if ($user->role === 'admin') return true;
        return $tx->submitted_by === $user->id && $tx->status === 'draft';
    }

    /**
     * Restore / force delete — usually admin only (tweak as you like).
     */
    public function restore(User $user, FuelTransaction $tx): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, FuelTransaction $tx): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Custom abilities for your workflow
     */

    // Creator moves draft → submitted
    public function submit(User $user, FuelTransaction $tx): bool
    {
        return $tx->submitted_by === $user->id && $tx->status === 'draft';
    }

    // Supervisor moves submitted → approved_supervisor
    public function approveAsSupervisor(User $user, FuelTransaction $tx): bool
    {
        return $user->role === 'supervisor' && $tx->status === 'submitted';
    }

    // Director moves approved_supervisor → approved_director
    public function approveAsDirector(User $user, FuelTransaction $tx): bool
    {
        return $user->role === 'director' && $tx->status === 'approved_supervisor';
    }

    // Supervisor/Director can reject during their respective steps
    public function reject(User $user, FuelTransaction $tx): bool
    {
        return in_array($user->role, ['supervisor','director'])
            && in_array($tx->status, ['submitted','approved_supervisor']);
    }

    // Accounts moves approved_director → paid
    public function markPaid(User $user, FuelTransaction $tx): bool
    {
        return $user->role === 'accounts' && $tx->status === 'approved_director';
    }
}
