@extends('layouts.finance')

@section('title', 'Detajet e Kuotës')

@section('content')
<div class="mb-6">
    <a href="{{ route('finance.fees.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kthehu</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Kuota — {{ $fee->player->user->name ?? '—' }}</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Fee details --}}
    <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold text-gray-700 mb-4 pb-2 border-b">Detajet</h2>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between"><dt class="text-gray-400">Lojtari</dt><dd class="font-medium">{{ $fee->player->user->name ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-400">Ekipi</dt><dd class="font-medium">{{ $fee->player->team->name ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-400">Periudha</dt><dd class="font-medium">{{ $fee->month }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-400">Shuma</dt><dd class="font-bold text-lg">{{ number_format($fee->amount, 2) }} €</dd></div>
            <div class="flex justify-between"><dt class="text-gray-400">Afati</dt><dd class="font-medium">{{ $fee->due_date }}</dd></div>
            <div class="flex justify-between items-center">
                <dt class="text-gray-400">Statusi</dt>
                <dd>
                    @php
                        $sc = ['paid'=>'#1a9e5c','unpaid'=>'#6b6b6b','delayed'=>'#f5a623','critical'=>'#e24b4a'];
                        $sl = ['paid'=>'Paguar','unpaid'=>'Pa paguar','delayed'=>'Me vonesë','critical'=>'Kritike'];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-semibold text-white"
                          style="background:{{ $sc[$fee->status] ?? '#6b6b6b' }};">{{ $sl[$fee->status] ?? $fee->status }}</span>
                </dd>
            </div>
            @if($fee->paid_at)
            <div class="flex justify-between"><dt class="text-gray-400">Data e pagesës</dt><dd class="font-medium" style="color:#1a9e5c;">{{ $fee->paid_at }}</dd></div>
            @endif
            @if($fee->payment_method)
            <div class="flex justify-between"><dt class="text-gray-400">Metoda</dt>
                <dd class="font-medium capitalize">{{ match($fee->payment_method) { 'cash'=>'Para cash', 'bank_transfer'=>'Transfer bankar', 'card'=>'Kartë', default=>$fee->payment_method } }}</dd>
            </div>
            @endif
            @if($fee->invoice_number)
            <div class="flex justify-between"><dt class="text-gray-400">Nr. Faturë</dt><dd class="font-medium">{{ $fee->invoice_number }}</dd></div>
            @endif
            @if($fee->transaction_number)
            <div class="flex justify-between"><dt class="text-gray-400">Nr. Transaksion</dt><dd class="font-medium">{{ $fee->transaction_number }}</dd></div>
            @endif
            @if($fee->authorization_number)
            <div class="flex justify-between"><dt class="text-gray-400">Nr. Autorizim</dt><dd class="font-medium">{{ $fee->authorization_number }}</dd></div>
            @endif
            @if($fee->document_path)
            <div class="flex justify-between items-center">
                <dt class="text-gray-400">Dëshmi</dt>
                <dd><a href="{{ Storage::url($fee->document_path) }}" target="_blank" class="text-sm underline" style="color:#185fa5;">Shiko dokumentin</a></dd>
            </div>
            @endif
        </dl>
    </div>

    {{-- Register payment --}}
    @if($fee->status !== 'paid')
    <div class="bg-white rounded-xl shadow-sm p-6" style="border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold text-gray-700 mb-4 pb-2 border-b">Regjistro Pagesën</h2>
        <form method="POST" action="{{ route('finance.fees.payment', $fee) }}" enctype="multipart/form-data"
              x-data="{ method: '' }">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Metoda e pagesës <span class="text-red-500">*</span></label>
                    <select name="method" x-model="method" required
                            class="w-full border @error('method') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none">
                        <option value="">— Zgjedh metodën —</option>
                        <option value="cash">Para cash</option>
                        <option value="bank_transfer">Transfer bankar</option>
                        <option value="card">Kartë</option>
                    </select>
                    @error('method')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div x-show="method === 'cash'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nr. Faturë</label>
                    <input type="text" name="invoice_number" value="{{ old('invoice_number') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none">
                </div>

                <div x-show="method === 'bank_transfer'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nr. Transaksion</label>
                    <input type="text" name="transaction_number" value="{{ old('transaction_number') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none">
                </div>

                <div x-show="method === 'card'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nr. Autorizim</label>
                    <input type="text" name="authorization_number" value="{{ old('authorization_number') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dëshmi pagese (opsionale)</label>
                    <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <p class="text-xs text-gray-400 mt-1">PDF, JPG ose PNG — maks. 5MB</p>
                </div>
            </div>
            <div class="mt-5">
                <button type="submit"
                        class="px-5 py-2 rounded-lg text-white text-sm font-semibold"
                        style="background:#1a9e5c;">
                    ✓ Konfirmo Pagesën
                </button>
            </div>
        </form>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-sm p-6 flex items-center justify-center" style="border:1.5px solid #1a9e5c;">
        <div class="text-center">
            <div class="text-5xl mb-3">✅</div>
            <div class="font-semibold text-lg" style="color:#1a9e5c;">Paguar</div>
            <div class="text-sm text-gray-500 mt-1">{{ $fee->paid_at }}</div>
        </div>
    </div>
    @endif

</div>
@endsection
