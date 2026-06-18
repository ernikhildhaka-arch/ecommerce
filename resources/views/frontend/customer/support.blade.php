{{--
    File: resources/views/frontend/customer/support.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@support()
    Route: GET  /support  →  customer.support
           POST /support  →  customer.support.store
--}}

@extends('frontend.layouts.customer')

@section('title', 'Support')

@section('page-title', 'Support Center')

@section('content')
<div class="space-y-8">

    {{-- ── NEW TICKET FORM ─────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100 flex items-center space-x-3">
            <div class="w-9 h-9 rounded-xl bg-green-50 text-organicGreen flex items-center justify-center">
                <i class="fa-solid fa-ticket"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-gray-800">Submit a Support Ticket</h3>
                <p class="text-xs text-gray-400">Our team typically responds within 24 hours.</p>
            </div>
        </div>

        <form action="{{ route('customer.support.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Subject --}}
                <div class="col-span-full">
                    <label for="subject" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Subject
                    </label>
                    <input type="text" name="subject" id="subject"
                           class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition"
                           value="{{ old('subject') }}" placeholder="e.g. My order hasn't arrived yet" required>
                    @error('subject')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Related Order (optional) --}}
                <div class="col-span-1">
                    <label for="order_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Related Order <span class="font-normal text-gray-400 normal-case">(optional)</span>
                    </label>
                    <select name="order_id" id="order_id"
                            class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition bg-white appearance-none">
                        <option value="">— Not related to a specific order —</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                                Order #{{ $order->order_number }} — ₹{{ number_format($order->total_amount, 2) }} ({{ ucfirst($order->status) }})
                            </option>
                        @endforeach
                    </select>
                    @error('order_id')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Message --}}
                <div class="col-span-full">
                    <label for="message" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Describe Your Issue
                    </label>
                    <textarea name="message" id="message" rows="5"
                              class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition resize-none"
                              placeholder="Please describe your issue in detail so our team can assist you quickly..." required>{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Submit --}}
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-organicGreen text-white hover:bg-opacity-95 text-xs px-5 py-3 rounded-xl font-bold transition flex items-center space-x-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Submit Ticket</span>
                </button>
            </div>

        </form>
    </div>

    {{-- ── PREVIOUS TICKETS TABLE ───────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100 flex items-center space-x-3">
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-gray-800">My Previous Tickets</h3>
                <p class="text-xs text-gray-400">Track the status of all your support requests.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-400 text-xs font-semibold uppercase tracking-wider border-b border-gray-100">
                        <th class="py-3 px-6">#</th>
                        <th class="py-3 px-6">Subject</th>
                        <th class="py-3 px-6 hidden md:table-cell">Submitted</th>
                        <th class="py-3 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-gray-600">
                    @forelse($tickets as $ticket)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4 px-6 text-gray-400 text-xs font-mono">{{ $loop->iteration }}</td>
                            <td class="py-4 px-6">
                                <a href="{{ route('customer.support.show', $ticket->id) }}" class="font-semibold text-gray-800 text-sm hover:text-organicGreen transition">
                                    {{ $ticket->subject }}
                                </a>
                                <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ Str::limit($ticket->message, 80) }}</p>
                            </td>
                            <td class="py-4 px-6 hidden md:table-cell">
                                <span class="text-xs text-gray-500">{{ $ticket->created_at->format('M d, Y') }}</span>
                                <span class="block text-[11px] text-gray-400">{{ $ticket->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $statusBadge = match($ticket->status ?? 'open') {
                                        'open'       => 'bg-yellow-50 text-yellow-600',
                                        'in_progress'=> 'bg-blue-50 text-blue-600',
                                        'resolved'   => 'bg-green-50 text-green-600',
                                        'closed'     => 'bg-gray-100 text-gray-500',
                                        default      => 'bg-gray-50 text-gray-500',
                                    };
                                @endphp
                                <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $statusBadge }}">
                                    {{ ucwords(str_replace('_', ' ', $ticket->status ?? 'open')) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-14 text-center text-gray-400">
                                <i class="fa-solid fa-ticket text-3xl block mb-3 opacity-30"></i>
                                <p class="text-sm font-medium text-gray-500">No tickets submitted yet.</p>
                                <p class="text-xs text-gray-400 mt-1">Use the form above to raise your first support request.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- ── CONTACT INFO CARDS ───────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center space-x-4">
            <div class="w-10 h-10 rounded-xl bg-green-50 text-organicGreen flex items-center justify-center flex-shrink-0">
                <i class="fa-brands fa-whatsapp text-lg"></i>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-medium">WhatsApp Support</p>
                <p class="text-sm font-bold text-gray-800">+91 98765 43210</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center space-x-4">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-envelope text-lg"></i>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-medium">Email Support</p>
                <p class="text-sm font-bold text-gray-800">support@abhinandan.in</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center space-x-4">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-organicGold flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-clock text-lg"></i>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-medium">Working Hours</p>
                <p class="text-sm font-bold text-gray-800">Mon–Sat, 9am–7pm</p>
            </div>
        </div>

    </div>

</div>
@endsection
