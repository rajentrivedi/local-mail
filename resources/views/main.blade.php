@extends('local-emails::components.content')
@section('content')
<div class="max-full mx-auto">
    <div class="bg-white rounded-lg shadow p-6">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Local Mail Viewer</h1>
            <input type="hidden" name="email" id="email" value="{{ request()->email }}">
            <a href="{{route('emails.list', ['email' => request()->email])}}" class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-white bg-blue-500 hover:bg-blue-600">
                <svg class="w-5 h-5 mr-2 text-white" width="20px" height="20px" viewBox="0 0 50 50" xmlns="http://www.w3.org/2000/svg"><path d="M25 38c-7.2 0-13-5.8-13-13 0-3.2 1.2-6.2 3.3-8.6l1.5 1.3C15 19.7 14 22.3 14 25c0 6.1 4.9 11 11 11 1.6 0 3.1-.3 4.6-1l.8 1.8c-1.7.8-3.5 1.2-5.4 1.2z"/><path d="M34.7 33.7l-1.5-1.3c1.8-2 2.8-4.6 2.8-7.3 0-6.1-4.9-11-11-11-1.6 0-3.1.3-4.6 1l-.8-1.8c1.7-.8 3.5-1.2 5.4-1.2 7.2 0 13 5.8 13 13 0 3.1-1.2 6.2-3.3 8.6z"/><path d="M18 24h-2v-6h-6v-2h8z"/><path d="M40 34h-8v-8h2v6h6z"/></svg>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.838 7a9 9 0 11-7.493-7.493L20 9"></path>
                </svg>
                Refresh
            </a>
        </div>

        <div class="mb-6" id="emails">
            <h2 class="text-lg font-semibold text-gray-700 mb-3">Available Emails</h2>
            @if(isset($emails) && $emails->count() > 0)
                <div class="space-y-3">
                    @foreach($emails as $email)
                        <div class="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-medium text-gray-900">{{ $email->subject }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">
                                        To:
                                        @if(is_array($email->to))
                                            {{ implode(', ', $email->to) }}
                                        @else
                                            {{ $email->to }}
                                        @endif
                                    </p>
                                </div>
                               <div class="flex flex-col text-xs text-gray-500">
                                    <span>{{ $email->created_at->format('M d, Y H:i') }}</span>
                                    <span class="font-bold text-xs">{{ \Carbon\Carbon::parse($email->created_at)->diffForHumans(['parts'=>3, 'short'=>true]) }}</span>
                                </div>
                            </div>
                            <div class="mt-3 text-sm text-gray-700 line-clamp-2">
                                {!! Str::limit(strip_tags($email->html_body ?? $email->text_body), 150) !!}
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('emails.show', $email->id) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    View Email →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <p>No emails found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
<!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        let email = document.getElementById('email').value;
        console.log(email);
        window.Echo.channel('local-email').listen('NewEmail', (e) => {
            console.log(e.email);
            if (e.email == email) {
                // implement a ajax call to get new emails and append to the list
                // and scroll to the top
                // and show a notification
                // and play a sound
                fetch('/emails?email=' + email)
                    .then(response => response.text())
                    .then(data => {
                        console.log(data);
                        document.getElementById('emails').innerHTML = data;
                        document.getElementById('emails').scrollIntoView();
                    });

            }
        });
    });
</script> -->
@endsection
