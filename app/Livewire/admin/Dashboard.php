<?php

namespace App\Livewire\Admin;

use App\Models\ContactMessage;
use Livewire\Component;

class Dashboard extends Component

{

    public function render()

    {
        return view('livewire.admin.dashboard', [
            'totalMessages' => ContactMessage::count(),
            'unreadMessages' => ContactMessage::where('is_read', false)->count(),
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
        ]);

    }

}