    <form wire:submit.prevent="update" class="row g-3">

        <!-- تاريخ القضية -->
        <div class="col-md-4">
            <label class="form-label">تاريخ القضية</label>
            <input type="date" wire:model="case_date" class="form-control @error('case_date') is-invalid @enderror">
            @error('case_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- رقم القضية -->
        <div class="col-md-4">
            <label class="form-label">رقم القضية</label>
            <input type="text" wire:model="case_number"
                class="form-control @error('case_number') is-invalid @enderror">
            @error('case_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- اسم القضية -->
        <div class="col-md-4">
            <label class="form-label">اسم القضية</label>
            <input type="text" wire:model="case_name" class="form-control @error('case_name') is-invalid @enderror">
            @error('case_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- اسم العميل -->
        <div class="col-md-4">
            <label class="form-label">اسم العميل</label>
            <input type="text" wire:model="client_name"
                class="form-control @error('client_name') is-invalid @enderror">
            @error('client_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- رقم الجوال -->
        <div class="col-md-4">
            <label class="form-label">رقم الجوال</label>
            <input type="text" wire:model="client_phone"
                class="form-control @error('client_phone') is-invalid @enderror">
            @error('client_phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- رقم الهوية -->
        <div class="col-md-4">
            <label class="form-label">رقم الهوية</label>
            <input type="text" wire:model="client_id_number"
                class="form-control @error('client_id_number') is-invalid @enderror">
            @error('client_id_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- عنوان العميل -->
        <div class="col-md-12">
            <label class="form-label">عنوان العميل</label>
            <input type="text" wire:model="client_address"
                class="form-control @error('client_address') is-invalid @enderror">
            @error('client_address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- اسم المحكمة -->
        <div class="col-md-6">
            <label class="form-label">اسم المحكمة</label>
            <input type="text" wire:model="court_name"
                class="form-control @error('court_name') is-invalid @enderror">
            @error('court_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- حالة القضية -->
        <div class="col-md-6">
            <label class="form-label">حالة القضية</label>
            <select wire:model="case_status" class="form-select @error('case_status') is-invalid @enderror">
                <option value="open">مفتوحة</option>
                <option value="closed">مغلقة</option>
                <option value="suspended">معلقة</option>
            </select>
            @error('case_status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- الجلسة الأولى -->
        <div class="col-md-6">
            <label class="form-label">تاريخ الجلسة الأولى</label>
            <input type="date" wire:model="first_session"
                class="form-control @error('first_session') is-invalid @enderror">
            @error('first_session')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <!-- مكان الجلسة -->
        <div class="col-md-6">
            <label class="form-label">مكان الجلسة</label>
            <input type="text" wire:model="session_location"
                class="form-control @error('session_location') is-invalid @enderror">
            @error('session_location')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- وقت الجلسة -->
        <div class="col-md-6">
            <label class="form-label">وقت الجلسة</label>
            <input type="time" wire:model="session_time"
                class="form-control @error('session_time') is-invalid @enderror">
            @error('session_time')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <!-- الطلب القضائي -->
        <div class="col-md-6">
            <label class="form-label">الطلب القضائي</label>
            <input type="text" wire:model="judicial_demand"
                class="form-control @error('judicial_demand') is-invalid @enderror">
            @error('judicial_demand')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- ملاحظات عامة -->
        <div class="col-md-12">
            <label class="form-label">ملاحظات عامة</label>
            <textarea wire:model="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"></textarea>
            @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- رفع ملفات القضية -->
        <div class="col-md-12">
            <label class="form-label">الوثائق والمرفقات</label>

            <!-- واجهة رفع الملفات -->
            <div class="border border-dashed rounded text-center p-4 mb-3 position-relative" style="cursor: pointer;">
                <i class="ri-upload-cloud-2-fill display-4 text-muted mb-2"></i>
                <p class="mb-0 text-muted">اضغط هنا لاختيار الملفات</p>
                <input type="file" wire:model="newDocuments" multiple
                    class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor: pointer;">
            </div>
            @error('newDocuments.*')
                <small class="text-danger d-block mb-2">{{ $message }}</small>
            @enderror

            <!-- عرض المرفقات القديمة -->
            @if ($documents)
                <label class="form-label fw-bold">📎 المرفقات القديمة:</label>
                <ul class="list-group mb-3">
                    @foreach ($documents as $index => $file)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ basename($file) }}</span>

                            <div class="btn-group">
                                <!-- عرض -->
                                <a href="{{ asset('storage/upload/' . $file) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary" title="عرض">
                                    <i class="ri-eye-line"></i>
                                </a>

                                <!-- حذف -->
                                <button type="button" class="btn btn-sm btn-danger"
                                    wire:click="removeOldDocument({{ $index }})" title="حذف">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <!-- عرض المرفقات الجديدة -->
            @if ($newDocuments)
                <label class="form-label fw-bold">📥 الملفات الجديدة:</label>
                <ul class="list-group">
                    @foreach ($newDocuments as $index => $file)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $file->getClientOriginalName() }}</span>

                            <button type="button" class="btn btn-sm btn-danger"
                                wire:click="removeNewDocument({{ $index }})" title="إزالة">
                                <i class="ri-close-line"></i>
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>



        <!-- الأرشفة -->
        <div class="col-12 form-check">
            <input type="checkbox" wire:model.defer="archived" class="form-check-input" id="archived">
            <label class="form-check-label" for="archived">تم الانتهاء من القضية وتحويلها للأرشيف</label>
        </div>


        <!-- زر الحفظ -->
        <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary">
                <i class="las la-save me-1"></i> حفظ القضية
            </button>
        </div>
    </form>
