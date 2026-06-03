<?php

namespace App\Livewire\Admin;

use App\Models\Certificates as CertificatesModel;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser;

class Certificates extends Component
{
    use WithFileUploads;

    // 'idle' | 'review' | 'confirm'
    public string $step = 'idle';
    public string $entryMode = 'auto';

    public $file;
    public bool $loading = false;
    public ?string $error = null;

    // Fields
    public ?string $name          = null;
    public ?string $holder_name   = null;
    public ?string $organizer_name = null;
    public ?string $credential_id = null;
    public ?string $issued_at     = null;
    public ?string $expired_at    = null;
    public ?string $file_path     = null;
    public bool $is_pinned        = false;

    public function setEntryMode(string $mode): void
    {
        if (! in_array($mode, ['auto', 'manual'], true)) {
            return;
        }

        $this->entryMode = $mode;
        $this->error = null;

        if ($mode === 'manual') {
            $this->step = 'idle';
        }
    }

    public function extract()
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }
        $this->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:25600',
        ]);

        $this->loading = true;
        $this->error   = null;

        try {
            $mimeType = $this->file->getMimeType();

            if ($mimeType !== 'application/pdf') {
                throw new \Exception('Groq hanya support PDF. Upload file PDF ya.');
            }

            $parser = new Parser();
            $pdf    = $parser->parseFile($this->file->getRealPath());
            $text   = $pdf->getText();

            if (empty(trim($text))) {
                throw new \Exception('PDF tidak bisa dibaca (mungkin hasil scan). Coba upload versi digital.');
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.groq.key'),
                'Content-Type'  => 'application/json',
            ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'    => 'llama-3.3-70b-versatile',
                'messages' => [
                    [
                        'role'    => 'system',
                        'content' => 'Kamu adalah ekstraktor data sertifikat. Kembalikan HANYA JSON tanpa markdown, tanpa penjelasan apapun.',
                    ],
                    [
                        'role'    => 'user',
                        'content' => "Ekstrak informasi dari teks sertifikat berikut. Format JSON: {\"name\":\"\",\"holder_name\":\"\",\"organizer_name\":\"\",\"credential_id\":\"\",\"issued_at\":\"YYYY-MM-DD or null\",\"expired_at\":\"YYYY-MM-DD or null\"}\n\nTeks sertifikat:\n{$text}",
                    ],
                ],
                'temperature' => 0,
            ]);

            if (!$response->successful()) {
                throw new \Exception('Groq API gagal: ' . $response->status() . ' - ' . $response->body());
            }

            $result = $response->json('choices.0.message.content');
            $result = preg_replace('/```json|```/', '', $result);
            $data   = json_decode(trim($result), true);

            if (!$data || !isset($data['name'])) {
                throw new \Exception('Gagal parse JSON dari Groq. Response: ' . $result);
            }

            $this->file_path      = $this->file->store('certificates', 'public');
            $this->name           = $data['name']           ?? null;
            $this->holder_name    = $data['holder_name']    ?? null;
            $this->organizer_name = $data['organizer_name'] ?? null;
            $this->credential_id  = $data['credential_id']  ?? null;
            $this->issued_at      = $data['issued_at']      ?? null;
            $this->expired_at     = $data['expired_at']     ?? null;
            $this->is_pinned      = false;

            $this->step = 'review';

            $this->dispatch(
                'portfolio-swal',
                title: 'Certificate Parsed',
                text: 'Certificate data extracted successfully. Review the fields before saving.',
                icon: 'success'
            );
        } catch (\Exception $e) {
            $this->error = $e->getMessage();

            $this->dispatch(
                'portfolio-swal',
                title: 'Extraction Failed',
                text: $e->getMessage(),
                icon: 'error'
            );
        } finally {
            $this->loading = false;
        }
    }

    public function confirm()
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }
        $this->validate([
            'name'          => 'required|string',
            'holder_name'   => 'nullable|string',
            'organizer_name' => 'nullable|string',
            'credential_id' => 'nullable|string',
            'issued_at'     => 'nullable|date',
            'expired_at'    => 'nullable|date',
            'is_pinned'     => 'boolean',
        ]);

        $this->step = 'confirm';
    }

    public function save()
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }
        try {
            CertificatesModel::create([
                'name'          => $this->name,
                'holder_name'   => $this->holder_name,
                'organizer_name' => $this->organizer_name,
                'credential_id' => $this->credential_id,
                'issued_at'     => $this->issued_at,
                'expired_at'    => $this->expired_at,
                'file_path'     => $this->file_path,
                'is_pinned'     => $this->is_pinned,
            ]);

            $this->resetForm();
            $this->dispatch('certificate-saved');
            $this->dispatch(
                'portfolio-swal',
                title: 'Certificate Saved',
                text: 'Certificate has been stored in the archive.',
                icon: 'success'
            );
        } catch (\Throwable $e) {
            $this->dispatch(
                'portfolio-swal',
                title: 'Save Failed',
                text: $e->getMessage(),
                icon: 'error'
            );
        }
    }

    public function deleteCertificate(int $id): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }
        $cert = CertificatesModel::find($id);

        if (! $cert) {
            $this->error = 'Sertifikat tidak ditemukan.';

                $this->dispatch(
                    'portfolio-swal',
                    title: 'Certificate Missing',
                    text: 'The selected certificate was not found.',
                    icon: 'error'
                );

            return;
        }

        try {
            if ($cert->file_path && Storage::disk('public')->exists($cert->file_path)) {
                Storage::disk('public')->delete($cert->file_path);
            }

            $cert->delete();

            // clear any previous error and notify frontend
            $this->error = null;
            $this->dispatch('certificate-deleted');
            $this->dispatch(
                'portfolio-swal',
                title: 'Certificate Deleted',
                text: 'Certificate removed from the archive.',
                icon: 'success'
            );
        } catch (\Exception $e) {
            $this->error = 'Gagal menghapus sertifikat: ' . $e->getMessage();

            $this->dispatch(
                'portfolio-swal',
                title: 'Delete Failed',
                text: $this->error,
                icon: 'error'
            );
        }
    }

    public function saveManual()
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }
        $this->validate([
            'file'           => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:25600',
            'name'           => 'required|string',
            'holder_name'    => 'nullable|string',
            'organizer_name' => 'nullable|string',
            'credential_id'  => 'nullable|string',
            'issued_at'      => 'nullable|date',
            'expired_at'     => 'nullable|date',
            'is_pinned'      => 'boolean',
        ]);

        $this->file_path = $this->file->store('certificates', 'public');

        $this->save();
    }

    public function resetForm()
    {
        $this->step          = 'idle';
        $this->entryMode     = 'auto';
        $this->file          = null;
        $this->error         = null;
        $this->name          = null;
        $this->holder_name   = null;
        $this->organizer_name = null;
        $this->credential_id = null;
        $this->issued_at     = null;
        $this->expired_at    = null;
        $this->file_path     = null;
        $this->loading       = false;
        $this->is_pinned     = false;
    }

    public function togglePin(int $id): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');
            return;
        }
        $cert = CertificatesModel::find($id);

        if (! $cert) {
            $this->error = 'Sertifikat tidak ditemukan.';

            $this->dispatch(
                'portfolio-swal',
                title: 'Certificate Missing',
                text: 'The selected certificate was not found.',
                icon: 'error'
            );

            return;
        }

        $cert->is_pinned = ! $cert->is_pinned;
        $cert->save();

        $this->error = null;

        $this->dispatch(
            'portfolio-swal',
            title: $cert->is_pinned ? 'Certificate Pinned' : 'Certificate Unpinned',
            text: $cert->is_pinned
                ? 'Certificate is now highlighted at the top.'
                : 'Certificate removed from the highlighted list.',
            icon: 'success'
        );
    }

    public function render()
    {
        $certificates = CertificatesModel::orderByDesc('is_pinned')->latest()->get();
        $total        = $certificates->count();
        $expiringSoon = $certificates->filter->isExpiringSoon()->count();
        $expired      = $certificates->filter->isExpired()->count();
        $valid        = $certificates->filter->isValid()->count();

        return view('livewire.admin.certificates', compact(
            'certificates', 'total', 'valid', 'expiringSoon', 'expired'
        ));
    }
}