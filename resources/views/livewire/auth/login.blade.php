<div class="card shadow-lg border-0 overflow-hidden rounded-4">
    <div class="card-body p-4 p-sm-5">

        {{-- رأس الصفحة --}}
        <div class="text-center mb-4">
            {{-- شعار الموقع --}}
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="mb-3" style="width: 80px; height: 80px; object-fit: contain; border-radius: 50%; box-shadow: 0 4px 24px rgba(0,0,0,0.12);">
            <h5 class="fw-semibold">تسجيل الدخول إلى حسابك</h5>
            <p class="text-muted">أدخل بيانات اعتمادك لتسجيل الدخول إلى حسابك.</p>
        </div>

        {{-- نموذج الدخول --}}
        <form wire:submit.prevent="login" class="mt-4">
            {{-- البريد الإلكتروني --}}
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">البريد الإلكتروني</label>
                <input type="email" wire:model.defer="email" id="email" dir="ltr" inputmode="email"
                    autocomplete="username" class="form-control form-control-lg @error('email') is-invalid @enderror"
                    placeholder="name@example.com">
                @error('email')
                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror
            </div>

            {{-- كلمة المرور --}}
            <div class="mb-3">
                <label for="password-input" class="form-label fw-semibold">كلمة المرور</label>
                <div class="position-relative">
                    <input type="password" wire:model.defer="password"
                        class="form-control form-control-lg pe-5 password-input @error('password') is-invalid @enderror"
                        id="password-input" autocomplete="current-password" placeholder="••••••••">
                    <button type="button"
                        class="btn btn-link text-muted position-absolute top-50 end-0 translate-middle-y pe-3 password-addon"
                        id="password-addon" aria-label="إظهار/إخفاء كلمة المرور">
                        <i class="ri-eye-fill align-middle fs-5"></i>
                    </button>
                </div>
                @error('password')
                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror
            </div>

            {{-- تذكرني --}}
            <div class="form-check mb-4">
                <input type="checkbox" wire:model="remember" class="form-check-input" id="remember-check">
                <label class="form-check-label" for="remember-check">تذكرني</label>
            </div>

            {{-- زر الدخول --}}
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg fw-bold">
                    <i class="ri-login-box-line ms-1 align-middle"></i>
                    تسجيل الدخول
                </button>
            </div>
        </form>

    </div>
</div>
