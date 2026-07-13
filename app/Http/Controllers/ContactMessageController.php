<?php

namespace App\Http\Controllers;

use App\Actions\StoreContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function store(Request $request, StoreContactMessage $storeContactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255', 'regex:/^([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}|\+?\d[\d\s().-]{7,}\d)$/'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        try {
            $storeContactMessage->handle($validated, $request->ip(), $request->userAgent());

            return back()->with('portfolio_swal', [
                'title' => 'Message Sent',
                'text' => 'Pesan terkirim. Saya akan balas secepatnya lewat email atau WhatsApp.',
                'icon' => 'success',
            ]);
        } catch (\Throwable $e) {
            return back()->with('portfolio_swal', [
                'title' => 'Send Failed',
                'text' => $e->getMessage(),
                'icon' => 'error',
            ])->withInput();
        }
    }
}
