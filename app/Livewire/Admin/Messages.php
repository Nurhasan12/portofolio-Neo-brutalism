<?php

namespace App\Livewire\Admin;

use App\Models\ContactMessage;
use Livewire\Component;
use Livewire\WithPagination;

class Messages extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function markAsRead(int $messageId): void
    {
        $message = ContactMessage::findOrFail($messageId);

        if (! $message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

            $this->dispatch(
                'portfolio-swal',
                title: 'Message Updated',
                text: 'Message marked as read.',
                icon: 'success'
            );
        }
    }

    public function render()
    {
        $query = ContactMessage::query()->latest();

        if ($this->search !== '') {
            $query->where(function ($builder) {
                $builder->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('subject', 'like', '%' . $this->search . '%')
                    ->orWhere('message', 'like', '%' . $this->search . '%');
            });
        }

        return view('livewire.admin.messages', [
            'messages' => $query->paginate(10),
            'totalMessages' => ContactMessage::count(),
            'unreadMessages' => ContactMessage::where('is_read', false)->count(),
        ]);
    }
}