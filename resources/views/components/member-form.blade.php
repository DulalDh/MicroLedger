@props([
    'action',
    'method' => 'POST',
    'member' => null,
    'submitLabel',
    'submitKey' => null,
])

<form action="{{ $action }}" method="POST" class="mx-auto w-full max-w-2xl space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method(strtoupper($method))
    @endif

    <div class="grid gap-2">
        <label for="name" class="text-sm font-semibold text-slate-700 dark:text-slate-200">
            <span data-i18n="name">{{ __('dashboard.name') }}</span>
            <span class="text-red-500" aria-hidden="true">*</span>
        </label>
        <input type="text" name="name" id="name" value="{{ old('name', $member?->name) }}" required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" @if ($errors->has('name')) aria-describedby="name-error" @endif class="rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 dark:bg-slate-950 dark:text-white {{ $errors->has('name') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15 dark:border-red-500' : 'border-slate-200 focus:border-teal-600 focus:ring-teal-600/15 dark:border-slate-700' }}">
        @error('name')
            <p id="name-error" class="text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-2">
        <label for="email" class="text-sm font-semibold text-slate-700 dark:text-slate-200" data-i18n="email">{{ __('dashboard.email') }}</label>
        <input type="email" name="email" id="email" value="{{ old('email', $member?->email) }}" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @if ($errors->has('email')) aria-describedby="email-error" @endif class="rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 dark:bg-slate-950 dark:text-white {{ $errors->has('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15 dark:border-red-500' : 'border-slate-200 focus:border-teal-600 focus:ring-teal-600/15 dark:border-slate-700' }}">
        @error('email')
            <p id="email-error" class="text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-2">
        <label for="phone" class="text-sm font-semibold text-slate-700 dark:text-slate-200">
            <span data-i18n="phone">{{ __('dashboard.phone') }}</span>
            <span class="text-red-500" aria-hidden="true">*</span>
        </label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $member?->phone) }}" required aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}" @if ($errors->has('phone')) aria-describedby="phone-error" @endif class="rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 dark:bg-slate-950 dark:text-white {{ $errors->has('phone') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15 dark:border-red-500' : 'border-slate-200 focus:border-teal-600 focus:ring-teal-600/15 dark:border-slate-700' }}">
        @error('phone')
            <p id="phone-error" class="text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-2">
        <label for="address" class="text-sm font-semibold text-slate-700 dark:text-slate-200">
            <span data-i18n="address">{{ __('dashboard.address') }}</span>
        </label>
        <input type="text" name="address" id="address" value="{{ old('address', $member?->address) }}" aria-invalid="{{ $errors->has('address') ? 'true' : 'false' }}" @if ($errors->has('address')) aria-describedby="address-error" @endif class="rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 dark:bg-slate-950 dark:text-white {{ $errors->has('address') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15 dark:border-red-500' : 'border-slate-200 focus:border-teal-600 focus:ring-teal-600/15 dark:border-slate-700' }}">
        @error('address')
            <p id="address-error" class="text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-2">
        <label for="status" class="text-sm font-semibold text-slate-700 dark:text-slate-200">
            <span data-i18n="status">{{ __('dashboard.status') }}</span>
            <span class="text-red-500" aria-hidden="true">*</span>
        </label>
        @php($selectedStatus = old('status', $member?->status ?: 'active'))
        <select name="status" id="status" required aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}" @if ($errors->has('status')) aria-describedby="status-error" @endif class="rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:ring-2 dark:bg-slate-950 dark:text-white {{ $errors->has('status') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15 dark:border-red-500' : 'border-slate-200 focus:border-teal-600 focus:ring-teal-600/15 dark:border-slate-700' }}">
            <option value="active" data-i18n="active" @selected($selectedStatus === 'active')>{{ __('dashboard.active') }}</option>
            <option value="inactive" data-i18n="inactive" @selected($selectedStatus === 'inactive')>{{ __('dashboard.inactive') }}</option>
        </select>
        @error('status')
            <p id="status-error" class="text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:focus:ring-offset-slate-950" @if ($submitKey) data-i18n="{{ $submitKey }}" @endif>{{ $submitLabel }}</button>
</form>
