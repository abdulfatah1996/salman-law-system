<?php

namespace App\Livewire\Admin\LegalCases;

use App\Models\LegalCase;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\File;

class CreateCaseForm extends Component
{
    use WithFileUploads;

    public $case_date;
    public $case_number;
    public $case_name;
    public $client_name;
    public $client_phone;
    public $client_address;
    public $client_id_number;
    public $court_name;
    public $case_status = 'open';
    public $first_session;
    public $session_location;
    public $session_time;
    public $judicial_demand;
    public $notes;
    public $archived = false;

    public $documents = []; // الملفات المؤقتة
    public $newFile; // الملف الجديد

    protected $rules = [
        'case_date'        => 'required|date',
        'case_number'      => 'required|string|max:255|unique:legal_cases,case_number',
        'case_name'        => 'required|string|max:255',
        'client_name'      => 'nullable|string|max:255',
        'client_phone'     => 'nullable|string|max:20',
        'client_address'   => 'nullable|string|max:255',
        'client_id_number' => 'nullable|string|max:50',
        'court_name'       => 'nullable|string|max:255',
        'case_status'      => 'required|in:open,closed,suspended',
        'first_session'    => 'nullable|date',
        'session_location' => 'nullable|string|max:255',
        'session_time'     => 'nullable|date_format:H:i',
        'judicial_demand'  => 'nullable|string|max:255',
        'notes'            => 'nullable|string',
        'archived'         => 'boolean',
        'documents.*'      => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        'newFile'          => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
    ];

    protected $messages = [
        'case_date.required' => 'تاريخ القضية مطلوب.',
        'case_number.required' => 'رقم القضية مطلوب.',
        'case_number.unique' => 'رقم القضية موجود بالفعل.',
        'case_name.required' => 'اسم القضية مطلوب.',
        'case_status.required' => 'حالة القضية مطلوبة.',
        'documents.*.mimes' => 'أنواع الملفات المسموحة: pdf, doc, docx, jpg, jpeg, png.',
        'documents.*.max' => 'الحد الأقصى لحجم الملف هو 2 ميجابايت.',
    ];

    public function mount()
    {
        $this->case_date = now()->format('Y-m-d');
        $this->first_session = now()->format('Y-m-d');
        $this->session_time = now()->format('H:i');
        $ids = LegalCase::pluck('id')->toArray();
        $nextId = !empty($ids) ? max($ids) + 1 : 1;
        $this->case_number = "قضية رقم - " . $nextId;
    }

    public function updatedNewFile()
    {
        $this->validateOnly('newFile');
        $this->documents[] = $this->newFile;
        $this->reset('newFile');
    }

    public function removeFile($index)
    {
        unset($this->documents[$index]);
        $this->documents = array_values($this->documents);
    }

    public function clearDocuments()
    {
        $this->documents = [];
    }

    public function store()
    {
        $validated = $this->validate();

        $case = LegalCase::create(collect($validated)->except(['documents', 'newFile'])->toArray());

        $storedPaths = [];

        foreach ($this->documents as $file) {
            $filename = $file->getClientOriginalName();
            $path = $file->storeAs($case->id, $filename, 'upload');
            $storedPaths[] = $path;
        }

        $case->update([
            'documents' => json_encode($storedPaths),
        ]);

        $this->dispatch('toast', 'تم إنشاء القضية بنجاح', 'success');
        return redirect()->route('admin.cases.index');
    }

    public function render()
    {
        return view('livewire.admin.legal-cases.create-case-form');
    }
}
