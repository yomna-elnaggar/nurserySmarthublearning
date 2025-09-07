@extends('backend.layout.layout')

@section('content')
<style>
    .contract-container {
        font-family: 'Cairo', sans-serif;
        direction: rtl;
        background: #fff;
        padding: 3rem;
        max-width: 900px;
        margin: 2rem auto;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        border-radius: 12px;
        color: #222;
    }
    .contract-container h2 {
        text-align: center;
        color: #00B4D3;
        margin-bottom: 2rem;
    }
    .contract-container h4 {
        color: #00B4D3;
        margin-top: 2rem;
        border-bottom: 1px solid #00B4D3;
        padding-bottom: 0.5rem;
    }
    .contract-container p, .contract-container li {
        line-height: 2;
        font-size: 1.1rem;
        margin: 1rem 0;
    }
    .form-control {
        width: 100%;
        padding: 0.5rem;
        font-size: 1rem;
        margin-top: 0.3rem;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    .btn {
        padding: 0.6rem 2rem;
        font-size: 1.1rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    .btn-success {
        background-color: #00B4D3;
        color: #fff;
    }
    .btn-primary {
        background-color: #006d99;
        color: #fff;
    }
    .text-danger {
        color: red;
        font-size: 0.9rem;
    }
    .signature-block {
        display: flex;
        justify-content: space-between;
        margin-top: 3rem;
    }
    .signature-block div {
        width: 45%;
        text-align: center;
        border-top: 1px solid #444;
        padding-top: 0.5rem;
    }
</style>

<div class="contract-container">
    <h2>@isset($contract) تعديل عقد تقديم خدمات تطبيق @else إنشاء عقد تقديم خدمات تطبيق @endisset</h2>

    <!-- Form Start -->
    <form method="POST" action="{{ route('nursery.contracts.store') }}" style="text-align:justify">
        @csrf
        @if (isset($contract))
            <input type="hidden" name="id" value="{{ $contract->id }}">
        @endif
        <input type="hidden" name="nursery_id" value="{{ $nursery->id }}">
        <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">

        <p>بتاريخ:
            @if (Auth::guard('superAdmin')->check())
                <input type="date" class="form-control" name="date" value="{{ old('date', $contract->date ?? '') }}" required>
                @error('date') <span class="text-danger">{{ $message }}</span> @enderror
            @else
                <span>{{ old('date', $contract->date ?? '') }}</span>
            @endif
        </p>

        <p>
            <strong>الطرف الثاني:</strong> السيد:
            @if (Auth::guard('superAdmin')->check())
                <input type="text" class="form-control" name="client_name" value="{{ old('client_name', $contract->client_name ?? '') }}" required>
                @error('client_name') <span class="text-danger">{{ $message }}</span> @enderror
            @else
                <span>{{ old('client_name', $contract->client_name ?? '') }}</span>
            @endif

            <br><strong>مدير حضانة:</strong> <span>{{ $nursery->name ?? '' }}</span><br>

            <strong>رقم قومي:</strong>
            @if (Auth::guard('superAdmin')->check())
                <input type="text" class="form-control" name="client_nid" value="{{ old('client_nid', $contract->client_nid ?? '') }}" required>
                @error('client_nid') <span class="text-danger">{{ $message }}</span> @enderror
            @else
                <span>{{ old('client_nid', $contract->client_nid ?? '') }}</span>
            @endif
        </p>

        <h4>البند الثالث - الرسوم:</h4>
        <p>يلتزم الطرف الثاني بدفع:
            @if (Auth::guard('superAdmin')->check())
                <input type="number" class="form-control" name="fee" value="{{ old('fee', $contract->fee ?? '') }}" required>
                @error('fee') <span class="text-danger">{{ $message }}</span> @enderror
            @else
                <span>{{ old('fee', $contract->fee ?? '') }}</span>
            @endif
            جنيه شهريًا عن كل طفل.
        </p>

        <h4>البند الرابع - مدة العقد:</h4>
        <p>من
            @if (Auth::guard('superAdmin')->check())
                <input type="date" class="form-control" name="start_date" value="{{ old('start_date', $contract->start_date ?? '') }}" required>
                @error('start_date') <span class="text-danger">{{ $message }}</span> @enderror
            @else
                <span>{{ old('start_date', $contract->start_date ?? '') }}</span>
            @endif
            إلى
            @if (Auth::guard('superAdmin')->check())
                <input type="date" class="form-control" name="end_date" value="{{ old('end_date', $contract->end_date ?? '') }}" required>
                @error('end_date') <span class="text-danger">{{ $message }}</span> @enderror
            @else
                <span>{{ old('end_date', $contract->end_date ?? '') }}</span>
            @endif
            (قابلة للتجديد)
        </p>

        <h4>البند الخامس - الدعم الفني:</h4>
        <p>عبر واتساب: 0102920905 - البريد الإلكتروني: multiurun@gmail.com</p>

        <h4>البند السادس - إنهاء العقد:</h4>
        <p>للطرف الأول الحق في إنهاء العقد فورًا عند مخالفة أي بند أو التأخر في السداد.</p>

        <hr>

        <div class="signature-block">
            <div>
                <strong>الطرف الأول</strong><br>
                شركة مالتي إيرن
            </div>
            <div>
                <strong>الطرف الثاني</strong><br>
                {{ old('client_name', $contract->client_name ?? '') }}
            </div>
        </div>

        @if (Auth::guard('superAdmin')->check())
        <div style="text-align: center; margin-top: 2rem;">
            <button type="submit" class="btn btn-success">
                @isset($contract) تحديث العقد @else إنشاء العقد @endisset
            </button>
        </div>
        @endif
    </form>

    <!-- Signature -->
    @isset($contract)
        @if (Auth::guard('admin')->check())
            <div style="margin-top: 3rem;">
                <form method="POST" action="{{ route('contracts.signature', $contract->id) }}">
                    @csrf
                    <label for="signature">التوقيع:</label>
                    <textarea name="signature" rows="3" class="form-control" placeholder="اكتب توقيعك هنا...">{{ old('signature', $contract->signature ?? '') }}</textarea>
                    @error('signature') <span class="text-danger">{{ $message }}</span> @enderror
                    <button class="btn btn-primary" style="margin-top: 1rem;">حفظ التوقيع</button>
                </form>
            </div>
        @else
            <p style="margin-top: 2rem;"><strong>التوقيع:</strong> {{ old('signature', $contract->signature ?? '') }}</p>
        @endif
    @endisset

</div>
@endsection
