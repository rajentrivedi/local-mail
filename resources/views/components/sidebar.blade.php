<aside class="w-72 h-full border-r bg-white p-4 overflow-auto no-scrollbar">
    <div class="mb-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-3">Emails</h2>
        <div class="space-y-2">
            @isset($emails)
                @forelse($emails as $email)
                <a href="{{ route('emails.show', $email->id) }}"
                    class="block px-3 py-2 rounded hover:bg-gray-50 flex gap-2 items-start no-underline transition-colors hover:bg-gray-400 text-blue-500">
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-slate-800 truncate">
                                @if(is_array($email->to))
                                {{ $email->to[0] ?? 'N/A' }}
                                @else
                                {{ $email->to }}
                                @endif
                            </span>
                            <span class="text-xs text-gray-500 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($email->created_at)->diffForHumans(['parts' => 3, 'short' => true]) }}
                            </span>
                        </div>
                        <span class="text-xs text-slate-600 truncate w-full block mt-1">
                            {{ $email->subject }}
                        </span>
                    </div>
                </a>
                <hr>
                @empty
                <div class="text-center py-4 text-gray-500 text-sm">
                    No emails available
                </div>
                @endforelse
            @else
                <div class="text-center py-4 text-gray-50 text-sm">
                    Loading emails...
                </div>
            @endisset
        </div>
    </div>
    <div class="mt-auto pt-4 border-t">
        <nav class="space-y-1">
            <!-- <form action="{{route('emails.list') }}" method="GET">
            @csrf
            <div class="flex flex-col mb-4">
                <label for="search" class="text-sm font-medium text-gray-700">Email</label>
                <input type="text" name="email" id="search" class="mt-1 p-2 border rounded-lg w-full" placeholder="example@xyz.com">
                <button type="submit" class="mt-2 bg-blue-500 text-white rounded-lg px-4 py-2 hover:bg-blue-600">Search</button>
            </div>
        </form> -->
            <!-- <a href="#" class="block px-3 py-2 rounded text-sm font-medium text-gray-700 hover:bg-gray-100">
                Refresh
            </a> -->
        </nav>
    </div>
</aside>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const emailInput = document.getElementById('email').value;
        window.Echo.channel('local-mail')
            .listen('NewEmail', (event) => {
                if (event.email === emailInput) {
                    window.location.reload();
                }
            });
    });
</script>