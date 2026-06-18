@extends('frontend.layouts.customer')

@section('title', 'Ticket Details #' . $ticket->id)

@section('page-title', 'Ticket Details #' . $ticket->id)

@section('content')
<div class="space-y-6 max-w-3xl">
    
    {{-- Back Link --}}
    <div>
        <a href="{{ route('customer.support') }}" class="text-xs font-bold text-gray-400 hover:text-organicGreen transition flex items-center space-x-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Support Center</span>
        </a>
    </div>

    {{-- Ticket Overview --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800">{{ $ticket->subject }}</h3>
                <p class="text-xs text-gray-400 mt-1">Submitted on {{ $ticket->created_at->format('M d, Y — h:i A') }}</p>
            </div>
            
            @php
                $statusBadge = match($ticket->status) {
                    'open'       => 'bg-yellow-50 text-yellow-600 border-yellow-200',
                    'in-progress'=> 'bg-blue-50 text-blue-600 border-blue-200',
                    'closed'     => 'bg-gray-100 text-gray-500 border-gray-200',
                    default      => 'bg-gray-50 text-gray-500 border-gray-200',
                };
            @endphp
            <span class="text-xs px-3 py-1 rounded-full font-bold border {{ $statusBadge }}">
                {{ ucwords(str_replace('_', ' ', $ticket->status)) }}
            </span>
        </div>

        <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 text-sm text-gray-700 leading-relaxed white-space-pre-line">
            <h4 class="font-bold text-gray-800 mb-2">My Message:</h4>
            {{ $ticket->message }}
        </div>
    </div>

    {{-- Conversation History --}}
    <div class="space-y-4">
        <h4 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Conversation</h4>
        
        @if($ticket->replies->count() > 0)
            <div class="flex flex-col space-y-4">
                @foreach($ticket->replies as $reply)
                    @php
                        $isAdmin = $reply->sender_type === 'admin';
                    @endphp
                    <div class="flex {{ $isAdmin ? 'justify-start' : 'justify-end' }}">
                        <div class="max-w-[85%] rounded-2xl p-4 text-sm leading-relaxed border {{
                            $isAdmin 
                                ? 'bg-white border-gray-100 text-gray-700 rounded-tl-none' 
                                : 'bg-organicGreen text-white border-organicGreen rounded-tr-none shadow-sm'
                        }}">
                            <div class="text-[10px] font-bold uppercase tracking-wider mb-1 {{ $isAdmin ? 'text-organicGreen' : 'text-organicGold' }}">
                                {{ $isAdmin ? 'Customer Support' : 'You' }} &bull; {{ $reply->created_at->diffForHumans() }}
                            </div>
                            <p class="whitespace-pre-line">{{ $reply->message }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-gray-100 p-8 text-center text-gray-400 text-sm">
                <i class="fa-solid fa-comments text-3xl block mb-2 opacity-30"></i>
                No messages or replies in this ticket yet.
            </div>
        @endif
    </div>

    {{-- Post Reply Form --}}
    @if($ticket->status !== 'closed')
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h4 class="text-sm font-bold text-gray-800 mb-4 flex items-center space-x-2">
                <i class="fa-solid fa-reply text-organicGreen"></i>
                <span>Post a Reply</span>
            </h4>
            
            <form action="{{ route('customer.support.reply', $ticket->id) }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <textarea name="message" id="message" rows="4" required
                              class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition resize-none"
                              placeholder="Type your message here..."></textarea>
                    @error('message')
                        <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-organicGreen text-white hover:bg-opacity-95 text-xs px-5 py-2.5 rounded-xl font-bold transition flex items-center space-x-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Send Message</span>
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="bg-gray-50 rounded-2xl border border-gray-100 p-5 text-center text-sm text-gray-500">
            <i class="fa-solid fa-lock mr-1"></i> This ticket has been resolved and closed. If you need further help, please open a new ticket.
        </div>
    @endif

</div>
@endsection
