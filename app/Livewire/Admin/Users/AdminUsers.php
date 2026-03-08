<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;

class AdminUsers extends Component
{
    public $roleFilter = '';
    public $statusFilter = '';

    public $rejectingUserId = null;
    public $rejectReason = '';

    public function mount()
    {
        $this->roleFilter = request()->query('role', '');
        $this->statusFilter = request()->query('status', '');
    }

    public function render()
    {
        $query = User::query();

        if ($this->roleFilter !== '') {
            $query->where('role', $this->roleFilter);
        }

        if ($this->statusFilter === 'pending') {
            $query->where('approval_status', 'pending');
        }

        if ($this->statusFilter === 'active') {
            $query->where('is_active', true);
        }

        $users = $query
            ->latest()
            ->get();

        return view('livewire.admin.users.admin-users', [
            'users' => $users
        ])->layout('layouts.admin.app');
    }

    public function toggleUser($id)
    {
        $user = User::findOrFail($id);

        $user->is_active = ! $user->is_active;
        $user->save();
    }

    public function approveUser($id)
    {
        $user = User::findOrFail($id);

        $user->approval_status = 'approved';
        $user->is_active = true;
        $user->save();
    }

    public function rejectUser($id)
    {
        $user = User::findOrFail($id);

        $user->approval_status = 'rejected';
        $user->is_active = false;
        $user->save();
    }

    public function startReject($id)
    {
        $this->rejectingUserId = $id;
        $this->rejectReason = '';
    }

    public function cancelReject()
    {
        $this->rejectingUserId = null;
        $this->rejectReason = '';
    }

    public function confirmReject($id)
    {
        $this->validate([
            'rejectReason' => 'required|string|min:3'
        ]);

        $user = User::findOrFail($id);
        $user->approval_status = 'rejected';
        $user->rejection_reason = $this->rejectReason; // si ce champ existe
        $user->save();

        $this->cancelReject();
    }

    public function suspendUser($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = false;
        $user->save();
    }

    public function activateUser($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = true;
        $user->save();
    }
}
