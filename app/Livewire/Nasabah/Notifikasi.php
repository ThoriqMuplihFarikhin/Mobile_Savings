<?php

namespace App\Livewire\Nasabah;

use App\Livewire\Concerns\AuthorizesRole;
use App\Models\LogNotifikasi;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.mobile')]
class Notifikasi extends Component
{
    use AuthorizesRole;
    use WithPagination;

    protected function requiredRole(): string
    {
        return 'nasabah';
    }

    public function render()
    {
        $notifikasi = LogNotifikasi::query()
            ->where('nasabah_id', Auth::id())
            ->where('channel', 'in_app')
            ->latest()
            ->paginate(15);

        return view('livewire.nasabah.notifikasi', compact('notifikasi'));
    }

    public function markAsRead($id)
    {
        LogNotifikasi::query()
            ->where('id', $id)
            ->where('nasabah_id', Auth::id())
            ->where('channel', 'in_app')
            ->update(['is_read' => true]);
    }

    public function markAllRead()
    {
        LogNotifikasi::query()
            ->where('nasabah_id', Auth::id())
            ->where('channel', 'in_app')
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
