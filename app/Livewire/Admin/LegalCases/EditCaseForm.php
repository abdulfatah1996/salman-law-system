<?php

namespace App\Livewire\Admin\LegalCases;

use App\Models\LegalCase;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class EditCaseForm extends Component
{
    use WithFileUploads;

    public $caseId;
    public LegalCase $case;

    public $case_date, $case_number, $case_name;
    public $client_name, $client_phone, $client_address, $client_id_number;
    public $court_name, $case_status = 'open';
    public $first_session, $session_location, $session_time;
    public $judicial_demand, $notes, $archived = false;

    public $documents = [];         // الملفات القديمة
    public $newDocuments = [];      // الملفات الجديدة

    public function mount($caseId)
    {

        $this->caseId = $caseId;
        $this->case = LegalCase::findOrFail($caseId);
        $this->fill([
            'case_date'        => optional($this->case->case_date)->format('Y-m-d'),
            'case_number'      => $this->case->case_number,
            'case_name'        => $this->case->case_name,
            'client_name'      => $this->case->client_name,
            'client_phone'     => $this->case->client_phone,
            'client_address'   => $this->case->client_address,
            'client_id_number' => $this->case->client_id_number,
            'court_name'       => $this->case->court_name,
            'case_status'      => $this->case->case_status,
            'first_session'    => optional($this->case->first_session)->format('Y-m-d'),
            'session_location' => $this->case->session_location,
            'session_time' => optional($this->case->session_time)->format('H:i'),
            'judicial_demand'  => $this->case->judicial_demand,
            'notes'            => $this->case->notes,
            'archived'         => $this->case->archived,
            'documents'        => is_array($this->case->documents)
                ? $this->case->documents
                : json_decode($this->case->documents ?? '[]', true),
        ]);
    }

    protected function rules()
    {
        return [
            'case_date'        => 'required|date',
            'case_number'      => 'required|string|max:255',
            'case_name'        => 'required|string|max:255',
            'client_name'      => 'nullable|string|max:255',
            'client_phone'     => 'nullable|string|max:20',
            'client_address'   => 'nullable|string|max:255',
            'client_id_number' => 'nullable|string|max:50',
            'court_name'       => 'nullable|string|max:255',
            'case_status'      => 'required|in:open,closed,suspended',
            'first_session'    => 'nullable|date',
            'session_location' => 'nullable|string|max:255',
            'session_time' => 'nullable|date_format:H:i',
            'judicial_demand'  => 'nullable|string|max:255',
            'notes'            => 'nullable|string',
            'archived'         => 'boolean',
            'newDocuments.*'   => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ];
    }

    // Custom validation messages
    protected function messages()
    {
        return [
            'case_date.required' => 'تاريخ القضية مطلوب.',
            'case_number.required' => 'رقم القضية مطلوب.',
            'case_name.required' => 'اسم القضية مطلوب.',
            'case_status.required' => 'حالة القضية مطلوبة.',
            'newDocuments.*.mimes' => 'أنواع الملفات المسموحة: pdf, doc, docx, jpg, jpeg, png.',
            'newDocuments.*.max' => 'الحد الأقصى لحجم الملف هو 2 ميجابايت.',
            'documents.*.mimes' => 'أنواع الملفات المسموحة: pdf, doc, docx, jpg, jpeg, png.',
            'documents.*.max' => 'الحد الأقصى لحجم الملف هو 2 ميجابايت.',
            'session_time.date_format' => 'تنسيق وقت الجلسة غير صحيح. يجب أن يكون بتنسيق H:i.',
        ];
    }

    public function removeOldDocument($index)
    {
        $file = $this->documents[$index] ?? null;

        if ($file && Storage::disk('upload')->exists($file)) {
            Storage::disk('upload')->delete($file);
        }

        unset($this->documents[$index]);
        $this->documents = array_values($this->documents);
    }

    public function removeNewDocument($index)
    {
        unset($this->newDocuments[$index]);
        $this->newDocuments = array_values($this->newDocuments);
    }

    public function update()
    {
        $this->validate();

        $newFiles = [];

        if ($this->newDocuments) {
            foreach ($this->newDocuments as $file) {
                $filename = $file->getClientOriginalName();
                $path = $file->storeAs($this->case->id, $filename, 'upload');
                $newFiles[] = $path;
            }
        }

        $mergedDocuments = array_merge($this->documents ?? [], $newFiles);

        $this->case->update([
            'case_date'        => $this->case_date,
            'case_number'      => $this->case_number,
            'case_name'        => $this->case_name,
            'client_name'      => $this->client_name,
            'client_phone'     => $this->client_phone,
            'client_address'   => $this->client_address,
            'client_id_number' => $this->client_id_number,
            'court_name'       => $this->court_name,
            'case_status'      => $this->case_status,
            'first_session'    => $this->first_session,
            'session_location' => $this->session_location,
            'session_time'     => $this->session_time,
            'judicial_demand'  => $this->judicial_demand,
            'notes'            => $this->notes,
            'archived'         => $this->archived,
            'documents'        => $mergedDocuments,
        ]);

        $this->dispatch('toast', 'تم تعديل القضية بنجاح ✅', 'success');
        return redirect()->route('admin.cases.index');
    }

    public function render()
    {
        return view('livewire.admin.legal-cases.edit-case-form');
    }
}
