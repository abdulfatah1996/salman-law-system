{{-- resources/views/livewire/admin/settings/password-card.blade.php --}}
<div>
    <div class="card h-100">
        <div class="card-body">
            <h5 class="card-title mb-2"><i class="bi bi-shield-lock"></i> تغيير كلمة المرور</h5>
            <p class="text-muted small mb-3">أدخل كلمة المرور الحالية ثم الجديدة مع التأكيد.</p>

            <form wire:submit.prevent="save">
                <div class="mb-3">
                    <label class="form-label">كلمة المرور الحالية</label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                        wire:model.defer="current_password">
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">كلمة المرور الجديدة</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        wire:model.defer="password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" class="form-control" wire:model.defer="password_confirmation">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary" wire:click="resetForm">تفريغ</button>
                    <button class="btn btn-warning" wire:loading.attr="disabled">
                        <span wire:loading.remove>حفظ</span>
                        <span wire:loading>جاري الحفظ...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
