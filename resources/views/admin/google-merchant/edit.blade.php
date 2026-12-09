@extends('layouts.admin')

@section('meta_title', 'Google Merchant - Admin')
@section('heading', 'Google Merchant')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    @if(session('status'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="text-lg font-extrabold">Product feed</h2>
        <p class="mt-1 text-sm leading-6 text-slate-600">Google can fetch this feed on a schedule. It includes active products with an image, and updates from your website whenever Google fetches it.</p>

        <div class="mt-4 rounded-xl bg-slate-50 p-4">
            <label for="merchant-feed-url" class="mb-2 block text-xs font-bold uppercase tracking-wide text-slate-500">Feed URL for Merchant Center</label>
            <div class="flex flex-col gap-2 sm:flex-row">
                <input id="merchant-feed-url" readonly value="{{ $feedUrl }}" class="min-w-0 flex-1 rounded-lg border-slate-300 bg-white text-sm" onclick="this.select()">
                <a href="{{ route('feeds.google-merchant') }}" target="_blank" rel="noopener" class="rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-bold text-slate-700 hover:bg-white">Preview feed</a>
            </div>
            <p class="mt-2 text-xs text-slate-500">Add the URL in Merchant Center under Products → Data sources and choose scheduled fetch. Your site must be live on its public HTTPS domain.</p>
        </div>
    </section>

    <form method="POST" action="{{ route('admin.google-merchant.update') }}" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        @csrf
        @method('PUT')

        <section>
            <h2 class="text-lg font-extrabold">Account and site verification</h2>
            <p class="mt-1 text-sm leading-6 text-slate-600">Save your Merchant Center account details and Google site verification code here.</p>

            <div class="mt-5 space-y-4">
                <label class="flex items-start gap-3 rounded-xl border border-slate-200 p-4">
                    <input type="checkbox" name="google_merchant_enabled" value="1" @checked(old('google_merchant_enabled', $settings->get('google_merchant_enabled', '1')) === '1') class="mt-1 rounded border-slate-300 text-slate-900">
                    <span>
                        <span class="block text-sm font-bold">Enable product feed</span>
                        <span class="mt-1 block text-xs leading-5 text-slate-500">When turned off, the public feed URL will return a not found page.</span>
                    </span>
                </label>

                <div>
                    <label for="google_merchant_id" class="mb-1.5 block text-sm font-bold">Merchant Center ID <span class="font-normal text-slate-500">(optional)</span></label>
                    <input id="google_merchant_id" name="google_merchant_id" inputmode="numeric" value="{{ old('google_merchant_id', $settings->get('google_merchant_id')) }}" class="w-full rounded-lg border-slate-300" placeholder="Example: 123456789">
                    @error('google_merchant_id')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="google_site_verification" class="mb-1.5 block text-sm font-bold">Google site verification code <span class="font-normal text-slate-500">(optional)</span></label>
                    <input id="google_site_verification" name="google_site_verification" value="{{ old('google_site_verification', $settings->get('google_site_verification')) }}" class="w-full rounded-lg border-slate-300" placeholder="Paste the content value from Google's HTML tag">
                    <p class="mt-1.5 text-xs leading-5 text-slate-500">Paste only the code from <code>content="..."</code> in Google's HTML tag method. Saving adds it to the public storefront page head.</p>
                    @error('google_site_verification')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <button class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800">Save Google Merchant settings</button>
    </form>
</div>
@endsection
