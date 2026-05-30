<?php

namespace App\Livewire\Admin;

use App\Models\ContactMessage;
use App\Models\Resume;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Dashboard extends Component

{
    use WithFileUploads;

    public $resume_id_file;

    public $resume_en_file;

    public function saveResumeId(): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }

        $this->validate([
            'resume_id_file' => 'required|file|mimes:pdf|max:10240',
        ]);

        $resume = Resume::first() ?? new Resume();

        if ($resume->resume_id_path) {
            Storage::disk('public')->delete($resume->resume_id_path);
        }

        $resume->resume_id_path = $this->resume_id_file->store('resumes', 'public');
        $resume->save();
        $this->resume_id_file = null;

        $this->dispatch('portfolio-swal', title: 'Resume Updated', text: 'Resume Indonesia berhasil disimpan.', icon: 'success');
    }

    public function saveResumeEn(): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }

        $this->validate([
            'resume_en_file' => 'required|file|mimes:pdf|max:10240',
        ]);

        $resume = Resume::first() ?? new Resume();

        if ($resume->resume_en_path) {
            Storage::disk('public')->delete($resume->resume_en_path);
        }

        $resume->resume_en_path = $this->resume_en_file->store('resumes', 'public');
        $resume->save();
        $this->resume_en_file = null;

        $this->dispatch('portfolio-swal', title: 'Resume Updated', text: 'Resume English berhasil disimpan.', icon: 'success');
    }

    public function deleteResumeId(): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }

        $resume = Resume::first();

        if (! $resume || ! $resume->resume_id_path) {
            $this->dispatch('portfolio-swal', title: 'Not Found', text: 'Resume Indonesia belum diupload.', icon: 'error');
            return;
        }

        Storage::disk('public')->delete($resume->resume_id_path);
        $resume->resume_id_path = null;
        $resume->save();

        $this->dispatch('portfolio-swal', title: 'Resume Deleted', text: 'Resume Indonesia dihapus.', icon: 'success');
    }

    public function deleteResumeEn(): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }

        $resume = Resume::first();

        if (! $resume || ! $resume->resume_en_path) {
            $this->dispatch('portfolio-swal', title: 'Not Found', text: 'Resume English belum diupload.', icon: 'error');
            return;
        }

        Storage::disk('public')->delete($resume->resume_en_path);
        $resume->resume_en_path = null;
        $resume->save();

        $this->dispatch('portfolio-swal', title: 'Resume Deleted', text: 'Resume English dihapus.', icon: 'success');
    }

    public function render()

    {
        return view('livewire.admin.dashboard', [
            'totalMessages' => ContactMessage::count(),
            'unreadMessages' => ContactMessage::where('is_read', false)->count(),
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
            'resume' => Resume::first(),
        ]);

    }

}