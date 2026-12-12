<?php

namespace App\Livewire\Admin;

use App\Models\ConfidentialHandoff;
use App\Models\Project;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Supreme Ideas CRM Phase 4 §4 (docs/blueprint/SupremeIdeasCRM_Phase4_InvoicingPaymentsHandoff.md).
 * Gated to ceo/staff roles only (this fork's real role vocabulary has no
 * literal "ceo" role — super_admin/admin fill that role, same mapping
 * TaskBoard already uses for "CEO or staff"). There is no code path for the
 * AI agent to reach this action at all, not just an instruction not to.
 */
#[Layout('components.layouts.admin')]
class ConfidentialHandoffUpload extends Component
{
    use WithFileUploads;

    public int $projectId;

    public $file;

    public bool $watermarked = false;

    public ?string $expiresAt = null;

    public function mount(Project $project): void
    {
        abort_unless(Auth::user()->hasAnyRole(['super_admin', 'admin', 'staff']), 403);
        $this->projectId = $project->id;
    }

    public function upload(): void
    {
        $this->validate([
            'file' => 'required|file|max:51200',
            'expiresAt' => 'nullable|date|after:now',
        ]);

        $disk = MediaStorage::privateDisk();
        $path = $this->file->store('confidential-handoffs', $disk);

        ConfidentialHandoff::create([
            'project_id' => $this->projectId,
            'released_by' => Auth::id(),
            'file_path' => $path,
            'file_name' => $this->file->getClientOriginalName(),
            'file_mime' => $this->file->getMimeType() ?: 'application/octet-stream',
            'watermarked' => $this->watermarked,
            'expires_at' => $this->expiresAt,
        ]);

        $this->reset('file', 'watermarked', 'expiresAt');
        session()->flash('flash_toast', ['type' => 'success', 'message' => 'File released to the client.']);
    }

    public function render()
    {
        $project = Project::with('confidentialHandoffs.releasedBy')->findOrFail($this->projectId);

        return view('livewire.admin.confidential-handoff-upload', ['project' => $project]);
    }
}
