{{-- resources/views/livewire/admin/settings/profile-card.blade.php --}}
<div>
    <div class="card h-100">
        <div class="card-body">
            <h5 class="card-title mb-2"><i class="bi bi-person-gear"></i> البيانات الشخصية</h5>
            <p class="text-muted small mb-3">عدّل بيانات حسابك واحفظ التغييرات.</p>

            @if (session('profile_ok'))
                <div class="alert alert-success">{{ session('profile_ok') }}</div>
            @endif

            <form wire:submit.prevent="save">
                <div class="mb-3">
                    <label class="form-label">الاسم</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                        wire:model.defer="name">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                        wire:model.defer="email">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">رقم الجوال (اختياري)</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror"
                        wire:model.defer="phone" placeholder="05xxxxxxxx">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">العنوان (اختياري)</label>
                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                        wire:model.defer="address" placeholder="الجبيل - طريق الملك عبدالعزيز - برج 101">
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">ملاحظات (اختياري)</label>
                    <textarea rows="3" class="form-control @error('notes') is-invalid @enderror" wire:model.defer="notes"
                        placeholder="أي بيانات إضافية تهم فريق الدعم أو الإدارة"></textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary" wire:click="resetForm">تفريغ</button>
                    <button class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>حفظ</span>
                        <span wire:loading>جاري الحفظ...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
