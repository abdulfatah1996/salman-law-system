<div class="position-fixed top-0 end-0 m-4" style="z-index: 9999;" wire:poll.2s="removeExpiredToasts">
    @foreach ($toasts as $toast)
        @php
            $types = [
                'primary' => ['icon' => 'ri-user-smile-line', 'text' => 'إشعار عام'],
                'secondary' => ['icon' => 'ri-check-double-line', 'text' => 'ملاحظة'],
                'success' => ['icon' => 'ri-notification-off-line', 'text' => 'نجاح العملية'],
                'danger' => ['icon' => 'ri-error-warning-line', 'text' => 'حدث خطأ!'],
                'warning' => ['icon' => 'ri-alert-line', 'text' => 'تحذير'],
                'info' => ['icon' => 'ri-information-line', 'text' => 'معلومة'],
                'dark' => ['icon' => 'ri-moon-line', 'text' => 'رسالة'],
            ];

            $type = $toast['type'] ?? 'primary';
            $icon = $types[$type]['icon'] ?? 'ri-user-smile-line';
            $text = $types[$type]['text'] ?? 'إشعار';
        @endphp

        <div class="mb-2 alert alert-{{ $type }} alert-dismissible alert-label-icon rounded-label fade show shadow" role="alert">
            <i class="{{ $icon }} label-icon"></i>
            <strong>{{ $text }}</strong> - {{ $toast['message'] }}
            <button type="button"
                wire:click="removeToast('{{ $toast['id'] }}')"
                class="btn-close" aria-label="إغلاق">
            </button>
        </div>
    @endforeach
</div>
