<x-app-layout title="Add City - Admin - UniRide Pakistan">
    <div class="mx-auto max-w-lg space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative">
                <h1 class="text-2xl font-black tracking-tight">Add City</h1>
                <p class="mt-1 text-xs text-slate-300">Add a new city to the UniRide Pakistan directory.</p>
            </div>
        </section>

        <form method="POST" action="{{ route('admin.cities.store') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 sm:p-8">
            @csrf

            <x-form-field name="name" label="City Name" :required="true">
                <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
            </x-form-field>

            <x-form-field name="province" label="Province / Territory" :required="true">
                <input id="province" name="province" type="text" value="{{ old('province') }}" required maxlength="60" class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
            </x-form-field>

            <div class="flex justify-end gap-2.5 border-t border-slate-100 pt-4">
                <a href="{{ route('admin.cities.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:opacity-95">Save City</button>
            </div>
        </form>
    </div>
</x-app-layout>
