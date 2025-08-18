<div>
    <!-- البحث -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="ابحث عن رقم العرض أو اسم العميل..."
                wire:model.live="search">
        </div>
    </div>

    <!-- الجدول -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم العرض</th>
                    <th>التاريخ</th>
                    <th>اسم العميل</th>
                    <th>رقم الهاتف</th>
                    <th>الحالة</th>
                    <th>القيمة الإجمالية</th>
                    <th>قيمة الخصم</th>
                    <th>الصافي</th>
                    <th>الخيارات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($offers as $index => $offer)
                    <tr wire:key="offer-{{ $offer->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $offer->offer_number }}</td>
                        <td>{{ $offer->offer_date }}</td>
                        <td>{{ $offer->client_name }}</td>
                        <td>{{ $offer->phone }}</td>
                        <td>
                            <span
                                class="badge
                                @if ($offer->status === 'جديد') bg-primary
                                @elseif($offer->status === 'مقبول') bg-success
                                @elseif($offer->status === 'مرفوض') bg-danger
                                @else bg-secondary @endif">
                                {{ $offer->status }}
                            </span>
                        </td>
                        <td class="text-success fw-bold">{{ number_format($offer->total_value, 2) }}</td>
                        <td class="text-danger">{{ number_format($offer->discount_value, 2) }}</td>
                        <td class="fw-bold">{{ number_format($offer->net_value, 2) }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <livewire:admin.price-offers.edit-price-offer-modal :priceOfferId="$offer->id" wire:key="edit-price-offer-{{ $offer->id }}" />
                                <livewire:admin.price-offers.delete-price-offer-modal :offer="$offer" wire:key="delete-price-offer-{{ $offer->id }}" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">لا توجد عروض أسعار مسجلة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- روابط الترقيم -->
    <div class="mt-3">
        {{ $offers->links() }}
    </div>
</div>
