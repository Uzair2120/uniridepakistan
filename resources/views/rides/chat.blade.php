<x-app-layout title="Ride Chat - UniRide Pakistan">
    <div class="mx-auto max-w-5xl space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-hero-aurora p-6 text-white shadow-xl sm:p-7">
            <div class="bg-dark-grid absolute inset-0"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-badge :status="$ride->status" />
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-400/30 bg-teal-400/10 px-3 py-0.5 text-xs font-semibold text-teal-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-teal-400 animate-pulse"></span>
                            {{ $ride->formattedDate() }} at {{ $ride->formattedTime() }}
                        </span>
                    </div>
                    <h1 class="text-xl font-black tracking-tight sm:text-2xl">
                        {{ $ride->from_location }} &rarr; {{ $ride->to_location }}
                    </h1>
                    <p class="text-xs text-slate-300">
                        Driver: <strong class="text-white">{{ $ride->driver->name }}</strong> &middot; {{ $ride->university->name }}
                    </p>
                </div>
                <a href="{{ route('rides.show', $ride) }}" class="rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold text-white backdrop-blur-md transition hover:bg-white/20">
                    &larr; Back to Ride
                </a>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-5 {{ $isDriver ? 'md:grid-cols-3' : '' }}">
            @if ($isDriver)
                <aside class="rounded-3xl border border-slate-200 bg-white p-5 shadow-xs space-y-3.5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-extrabold text-slate-900">Passenger Threads</h2>
                        <span class="rounded-full bg-teal-50 border border-teal-200 px-2.5 py-0.5 text-xs font-bold text-teal-800">
                            {{ $threads->count() }}
                        </span>
                    </div>

                    @if ($threads->isEmpty())
                        <p class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-4 text-xs leading-relaxed text-slate-500">
                            No passenger bookings yet. Each student who requests a seat gets their own private 1-on-1 chat thread here.
                        </p>
                    @else
                        <div class="space-y-2">
                            @foreach ($threads as $thread)
                                @php
                                    $isSelected = $activeBooking !== null && $activeBooking->id === $thread->id;
                                @endphp
                                <a
                                    href="{{ route('rides.chat', ['ride' => $ride, 'booking' => $thread->id]) }}"
                                    class="block rounded-2xl border p-3.5 transition {{ $isSelected ? 'border-teal-600 bg-teal-50/70 shadow-xs' : 'border-slate-200 bg-white hover:border-teal-300' }}"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-extrabold text-slate-900 truncate">{{ $thread->passenger->name }}</span>
                                        <x-status-badge :status="$thread->status" />
                                    </div>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $thread->seats }} {{ $thread->seats === 1 ? 'seat' : 'seats' }} &middot;
                                        {{ $thread->messages_count }} {{ $thread->messages_count === 1 ? 'message' : 'messages' }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </aside>
            @endif

            <section
                @if ($activeBooking !== null)
                    data-chat-container
                    data-poll-url="{{ route('rides.chat.messages', ['ride' => $ride, 'booking' => $activeBooking->id], false) }}"
                    data-booking-id="{{ $activeBooking->id }}"
                    data-last-id="{{ $lastMessageId }}"
                    data-current-user-id="{{ auth()->id() }}"
                    data-closed="{{ $isClosed ? 'true' : 'false' }}"
                @endif
                class="{{ $isDriver ? 'md:col-span-2' : '' }} rounded-3xl border border-slate-200 bg-white p-5 shadow-xs space-y-4 sm:p-6"
            >
                @if ($activeBooking === null)
                    <div class="py-14 text-center space-y-2">
                        <p class="text-base font-extrabold text-slate-900">No passenger conversations yet</p>
                        <p class="text-sm text-slate-600">
                            Once a student requests a seat on this ride, you can coordinate pickup details privately here.
                        </p>
                    </div>
                @else
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-gradient text-sm font-black text-white shadow-xs">
                                {{ strtoupper(substr($isDriver ? $activeBooking->passenger->name : $ride->driver->name, 0, 1)) }}
                            </span>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Private 1-on-1 Chat</p>
                                <h2 class="text-base font-extrabold text-slate-900">
                                    {{ $isDriver ? $activeBooking->passenger->name : $ride->driver->name }}
                                </h2>
                            </div>
                        </div>
                        <x-status-badge :status="$activeBooking->status" />
                    </div>

                    <div
                        data-chat-closed-banner
                        class="{{ $isClosed ? '' : 'hidden' }} rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900"
                    >
                        This chat is closed because the ride was cancelled or completed more than 48 hours ago. Past messages remain readable.
                    </div>

                    <div
                        data-chat-messages
                        class="max-h-96 min-h-56 overflow-y-auto space-y-3 rounded-2xl border border-slate-100 bg-slate-50/80 p-4"
                    >
                        @if ($messages->isEmpty())
                            <p data-chat-empty class="py-10 text-center text-sm text-slate-500">
                                No messages yet. Say Assalam-o-Alaikum to coordinate your pickup landmark!
                            </p>
                        @else
                            @foreach ($messages as $message)
                                @php
                                    $isOwn = $message->sender_id === auth()->id();
                                @endphp
                                <div data-message-id="{{ $message->id }}" class="flex {{ $isOwn ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[82%] rounded-2xl px-4 py-2.5 {{ $isOwn ? 'rounded-br-sm bg-brand-gradient text-white shadow-sm' : 'rounded-bl-sm border border-slate-200 bg-white text-slate-900 shadow-xs' }}">
                                        <div class="mb-1 flex items-center gap-2 text-[11px] {{ $isOwn ? 'text-teal-100' : 'text-slate-500' }}">
                                            <span class="font-semibold">{{ $message->sender->name }}</span>
                                            <span>{{ $message->created_at?->format('d M Y, g:i A') }}</span>
                                        </div>
                                        <p class="whitespace-pre-wrap break-words text-sm leading-relaxed">{{ $message->body }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    @if (! $isClosed)
                        <form method="POST" action="{{ route('rides.chat.store', $ride, false) }}" data-chat-form data-no-disable="true" class="space-y-2.5 border-t border-slate-100 pt-4">
                            @csrf
                            <input type="hidden" name="booking_id" value="{{ $activeBooking->id }}">
                            <label for="chat_body" class="sr-only">Message</label>
                            <textarea
                                id="chat_body"
                                name="body"
                                rows="2"
                                required
                                maxlength="1000"
                                placeholder="Write a private message (1 to 1000 characters)..."
                                class="block w-full rounded-2xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                            >{{ old('body') }}</textarea>

                            <p data-chat-error class="hidden text-xs font-medium text-red-600" role="alert"></p>
                            @error('body')
                                <p class="text-xs font-medium text-red-600" role="alert">{{ $message }}</p>
                            @enderror

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs text-slate-500">Live updates every 2s &middot; Press Enter to send (Shift+Enter for new line)</span>
                                <button type="submit" class="rounded-xl bg-brand-gradient px-5 py-2 text-sm font-bold text-white shadow-sm transition hover:opacity-95">
                                    Send Message &rarr;
                                </button>
                            </div>
                        </form>
                    @endif
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
