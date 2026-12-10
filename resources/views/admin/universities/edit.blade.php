<x-app-layout title="Edit University - Admin - UniRide Pakistan">
    <div class="mx-auto max-w-lg space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative">
                <h1 class="text-2xl font-black tracking-tight">Edit University</h1>
                <p class="mt-1 text-xs text-slate-300">Update details for {{ $university->name }}.</p>
            </div>
        </section>

        <form method="POST" action="{{ route('admin.universities.update', $university) }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs space-y-4 sm:p-8">
            @csrf
            @method('PUT')

            <x-form-field name="city_id" label="City" :required="true">
                <select id="city_id" name="city_id" required class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
                    @foreach ($cities as $city)
                        <option value="{{ $city->id }}" @selected((string) old('city_id', $university->city_id) === (string) $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
            </x-form-field>

            <x-form-field name="name" label="University Name" :required="true">
                <input id="name" name="name" type="text" value="{{ old('name', $university->name) }}" required maxlength="150" class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20">
            </x-form-field>

            <div class="flex justify-end gap-2.5 border-t border-slate-100 pt-4">
                <a href="{{ route('admin.universities.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:opacity-95">Update University</button>
            </div>
        </form>
    </div>
</x-app-layout>
