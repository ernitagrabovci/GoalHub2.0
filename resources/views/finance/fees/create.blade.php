@extends('layouts.finance')

@section('title', 'Shto Kuotë')

@section('content')
<div class="mb-6">
    <a href="{{ route('finance.fees.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kthehu</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Shto Kuotë të Re</h1>
</div>

<div class="max-w-lg bg-white rounded-xl shadow-sm p-6">
    <form method="POST" action="{{ route('finance.fees.store') }}">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lojtari <span class="text-red-500">*</span></label>
                <select name="player_id" class="w-full border @error('player_id') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none" required>
                    <option value="">— Zgjedh lojtarin —</option>
                    @foreach($players as $p)
                        <option value="{{ $p->id }}" {{ old('player_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->user->name ?? '—' }} ({{ $p->team->name ?? '—' }})
                        </option>
                    @endforeach
                </select>
                @error('player_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Muaji <span class="text-red-500">*</span></label>
                <input type="date" name="month" value="{{ old('month') }}"
                       class="w-full border @error('month') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none" required>
                @error('month')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Shuma (€) <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" name="amount" value="{{ old('amount', '30.00') }}"
                       class="w-full border @error('amount') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none" required>
                @error('amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Afati i pagesës <span class="text-red-500">*</span></label>
                <input type="date" name="due_date" value="{{ old('due_date') }}"
                       class="w-full border @error('due_date') border-red-400 @else border-gray-300 @enderror rounded-lg px-3 py-2 text-sm focus:outline-none" required>
                @error('due_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="mt-5 flex gap-3">
            <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-semibold" style="background:#185fa5;">
                Ruaj
            </button>
            <a href="{{ route('finance.fees.index') }}" class="px-5 py-2 rounded-lg text-gray-600 text-sm border border-gray-300">
                Anulo
            </a>
        </div>
    </form>
</div>
@endsection
