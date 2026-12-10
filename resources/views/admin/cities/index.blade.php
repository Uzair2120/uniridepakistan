<x-app-layout title="Manage Cities - Admin - UniRide Pakistan">
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-8">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <span class="inline-flex rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-bold text-teal-300">
                        Campus Directory
                    </span>
                    <h1 class="text-2xl font-black tracking-tight sm:text-3xl">Manage Cities</h1>
                    <p class="text-sm text-slate-300">Add, edit, or remove cities without assigned universities.</p>
                </div>
                <a href="{{ route('admin.cities.create') }}" class="rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-teal-500/25 hover:opacity-95">
                    + Add City
                </a>
            </div>
        </section>

        @include('admin._nav')

        @if ($cities->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm font-medium text-slate-600">
                No cities found.
            </div>
        @else
            <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-xs">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50/90 text-xs font-bold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-5 py-3.5">City</th>
                            <th class="px-5 py-3.5">Province</th>
                            <th class="px-5 py-3.5">Universities</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($cities as $city)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-4 font-extrabold text-slate-900">{{ $city->name }}</td>
                                <td class="px-5 py-4 text-slate-700">{{ $city->province }}</td>
                                <td class="px-5 py-4 font-semibold text-slate-700">{{ $city->universities_count }}</td>
                                <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.cities.edit', $city) }}" class="inline-block rounded-xl border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.cities.destroy', $city) }}" data-confirm="Delete {{ $city->name }}?" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-1.5 text-xs font-bold text-red-700 hover:bg-red-100">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                {{ $cities->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
