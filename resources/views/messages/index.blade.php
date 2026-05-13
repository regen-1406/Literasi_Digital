<x-app-layout title="Messages">

<div class="flex gap-0 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" style="height: calc(100vh - 120px)">

    {{-- Conversation List --}}
    <div class="w-72 border-r border-gray-100 flex flex-col">

        <div class="p-4 border-b border-gray-100">
            <h1 class="text-base font-bold text-gray-900 mb-3">Messages</h1>
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" placeholder="Search messages..."
                       class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>
        </div>

        <div class="flex-1 overflow-y-auto">
            @forelse($conversations as $otherId => $message)
                @php
                    $other = $message->sender_id === auth()->id()
                        ? $message->receiver
                        : $message->sender;
                @endphp
                <a href="{{ route('messages.index', ['with' => $other->id]) }}"
                   class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50
                   {{ request('with') == $other->id ? 'bg-blue-50' : '' }}">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-600 font-semibold text-sm">
                            {{ strtoupper(substr($other->name, 0, 2)) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $other->name }}</p>
                            <span class="text-xs text-gray-400 flex-shrink-0 ml-1">
                                {{ $message->created_at->diffForHumans(null, true) }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 truncate mt-0.5">{{ $message->body }}</p>
                    </div>
                </a>
            @empty
                <div class="flex flex-col items-center justify-center h-full py-12 px-4 text-center">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                        <i data-lucide="message-circle" class="w-5 h-5 text-gray-400"></i>
                    </div>
                    <p class="text-sm text-gray-500 font-medium">No conversations yet</p>
                    <p class="text-xs text-gray-400 mt-1">Start a conversation below</p>
                </div>
            @endforelse
        </div>

        {{-- New Message --}}
        <div class="p-4 border-t border-gray-100">
            <select id="newChatSelect"
                    onchange="if(this.value) window.location='{{ route('messages.index') }}?with='+this.value"
                    class="w-full border border-gray-200 rounded-xl text-xs px-3 py-2 text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-100">
                <option value="">+ Start new conversation</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                @endforeach
            </select>
        </div>

    </div>

    {{-- Chat Area --}}
    <div class="flex-1 flex flex-col">

        @if($activeUser)

            {{-- Chat Header --}}
            <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                <div class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-blue-600 font-semibold text-sm">
                        {{ strtoupper(substr($activeUser->name, 0, 2)) }}
                    </span>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">{{ $activeUser->name }}</p>
                    <p class="text-xs text-gray-400 capitalize">{{ $activeUser->role }}</p>
                </div>
            </div>

            {{-- Messages --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-4" id="messageArea">
                @forelse($activeMessages as $msg)
                    @if($msg->sender_id === auth()->id())
                    {{-- Sent --}}
                    <div class="flex justify-end">
                        <div class="max-w-xs lg:max-w-md">
                            <div class="bg-blue-600 text-white text-sm px-4 py-2.5 rounded-2xl rounded-tr-sm">
                                {{ $msg->body }}
                            </div>
                            <p class="text-xs text-gray-400 mt-1 text-right">
                                {{ $msg->created_at->format('h:i A') }}
                            </p>
                        </div>
                    </div>
                    @else
                    {{-- Received --}}
                    <div class="flex justify-start gap-2">
                        <div class="w-7 h-7 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <span class="text-blue-600 text-xs font-semibold">
                                {{ strtoupper(substr($activeUser->name, 0, 1)) }}
                            </span>
                        </div>
                        <div class="max-w-xs lg:max-w-md">
                            <div class="bg-gray-100 text-gray-800 text-sm px-4 py-2.5 rounded-2xl rounded-tl-sm">
                                {{ $msg->body }}
                            </div>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $msg->created_at->format('h:i A') }}
                            </p>
                        </div>
                    </div>
                    @endif
                @empty
                    <div class="flex flex-col items-center justify-center h-full text-center">
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                            <i data-lucide="message-circle" class="w-5 h-5 text-gray-400"></i>
                        </div>
                        <p class="text-sm text-gray-500 font-medium">No messages yet</p>
                        <p class="text-xs text-gray-400 mt-1">Send a message to start the conversation</p>
                    </div>
                @endforelse
            </div>

            {{-- Input --}}
            <div class="px-6 py-4 border-t border-gray-100">
                <form method="POST" action="{{ route('messages.store') }}"
                      class="flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $activeUser->id }}">
                    <input type="text" name="body" placeholder="Type a message..."
                           autocomplete="off"
                           class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300">
                    <button type="submit"
                            class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center hover:bg-blue-700 transition-colors flex-shrink-0">
                        <i data-lucide="send" class="w-4 h-4 text-white"></i>
                    </button>
                </form>
            </div>

        @else
            {{-- No active chat --}}
            <div class="flex-1 flex flex-col items-center justify-center text-center px-8">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mb-4">
                    <i data-lucide="message-circle" class="w-7 h-7 text-blue-400"></i>
                </div>
                <h2 class="text-base font-semibold text-gray-900 mb-1">Your Messages</h2>
                <p class="text-sm text-gray-400 max-w-xs">
                    Select a conversation from the left or start a new one to begin chatting.
                </p>
            </div>
        @endif

    </div>

</div>

<script>
    const area = document.getElementById('messageArea');
    if (area) area.scrollTop = area.scrollHeight;
</script>

</x-app-layout>