@extends('local-emails::components.content')

@section('content')
<div class="max-full mx-auto bg-white rounded-lg shadow p-6">
    
    <!-- Back button -->
    <div class="flex items-center mb-4">
        <a href="{{ route('emails.index') }}" 
           class="flex items-center text-blue-600 hover:text-blue-800 font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Search
        </a>
    </div>

    <!-- Subject and Date -->
    @if(!empty($emailMessage))
    <div class="flex items-start justify-between mb-6 pb-4 border-b">
        <h1 class="text-2xl font-semibold text-slate-900">{{ $emailMessage?->subject }}</h1>
        <span class="text-sm text-slate-500">{{ \Carbon\Carbon::parse($emailMessage?->created_at)->format('M j, Y g:i A') }}</span>
    </div>

    <!-- Sender Info -->
    <div class="flex items-start gap-3 mb-4 pb-4 border-b">
        @php
            $fromData = $emailMessage?->formatted_from ?? 'Unknown';
            $fromEmail = $fromData; // For now, use the same value
        @endphp
        <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-semibold text-slate-700">
            {{ substr($fromData, 0, 1) }}
        </div>
        <div class="flex-1">
            <div class="font-medium text-slate-800">
                
                {{ $fromData }}
                @if($fromEmail && $fromEmail != $fromData)
                    <span class="text-slate-500"><{{ $fromEmail }}></span>
                @endif
            </div>
            <div class="text-sm text-slate-500 mt-1">
                to 
                @if($emailMessage?->formatted_to && is_array($emailMessage?->formatted_to))
                    @foreach($emailMessage->formatted_to as $index => $recipient)
                        @if($index > 0), @endif
                        {{ $recipient }}
                    @endforeach
                @else
                    {{ $emailMessage?->to }}
                @endif
            </div>
        </div>
    </div>
    @if($emailMessage?->formatted_cc && is_array($emailMessage?->formatted_cc) && count(array_filter($emailMessage->formatted_cc)))
    <div class="mb-2 text-sm text-slate-500">
        cc:
        @foreach($emailMessage->formatted_cc as $index => $ccRecipient)
            @if($index > 0), @endif
            {{ $ccRecipient }}
        @endforeach
    </div>
    @endif

    @if($emailMessage?->formatted_bcc && is_array($emailMessage?->formatted_bcc) && count(array_filter($emailMessage->formatted_bcc)))
    <div class="mb-4 text-sm text-slate-500">
        bcc:
        @foreach($emailMessage->formatted_bcc as $index => $bccRecipient)
            @if($index > 0), @endif
            {{ $bccRecipient }}
        @endforeach
    </div>
    @endif

    <!-- Message Body -->
    <div class="mt-6 text-slate-700 leading-relaxed space-y-4">
        @if($emailMessage?->body && !empty($emailMessage))
            {!! $emailMessage->body !!}
        @elseif($emailMessage?->text_body && !empty($emailMessage))
            <pre class="whitespace-pre-wrap font-sans">{{ $emailMessage->text_body }}</pre>
        @else
            <p>No body content available.</p>
        @endif
    </div>

    <!-- Attachments -->
    @if($emailMessage?->attachments && is_array($emailMessage->attachments) && count($emailMessage->attachments) > 0)
    <div class="mt-8 border-t pt-4">
        <h3 class="text-sm font-medium text-slate-600 mb-2">Attachments</h3>
        <div class="flex flex-wrap gap-3">
            @foreach($emailMessage->attachments as $attachment)
                <a href="{{ $attachment['file_path'] }}" 
                   target="_blank"
                   class="flex items-center gap-2 px-3 py-2 bg-gray-100 rounded hover:bg-gray-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l-6m6 6l6-6" />
                    </svg>
                    {{ $attachment['filename'] ?? 'Attachment' }}
                </a>
            @endforeach
        </div>
    </div>
    @endif
    @else
        <p>No email message found.</p>
    @endif

    <!-- CC and BCC -->
    
</div>
@endsection