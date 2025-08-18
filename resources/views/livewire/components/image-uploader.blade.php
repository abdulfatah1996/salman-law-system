<div class="card border-dashed text-center p-4">
    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- مربع الرفع -->
    <label class="d-block border rounded-3 py-5 cursor-pointer bg-light text-muted"
        style="border: 2px dashed #aaa;">
        <i class="fas fa-upload fa-2x mb-2"></i>
        <p class="mb-0">أرفق ملفات أو صور (PDF, JPG, PNG...)</p>
        <input type="file" wire:model="files" multiple class="d-none">
    </label>

    <!-- عرض الأخطاء -->
    @error('files.*')
        <div class="text-danger mt-2">{{ $message }}</div>
    @enderror

    <!-- قائمة الملفات -->
    @if ($files)
        <ul class="list-group mt-4 text-start">
            @foreach ($files as $index => $file)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-file-alt me-2 text-primary"></i>
                        {{ $file->getClientOriginalName() }}
                    </div>
                    <button wire:click="removeFile({{ $index }})" type="button" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-times"></i>
                    </button>
                </li>
            @endforeach
        </ul>
    @endif

    <!-- زر الحفظ -->
    <div class="mt-4">
        <button wire:click="save" class="btn btn-success">
            <i class="fas fa-save me-1"></i> حفظ الملفات
        </button>
    </div>
</div>
