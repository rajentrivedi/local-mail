@extends('local-emails::components.content')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg w-full shadow p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Local Mail Viewer</h1>
        <form action="{{route('emails.list') }}" method="GET">
            @csrf
            <div class="flex flex-col mb-4">
                <label for="search" class="text-sm font-medium text-gray-700">Email</label>
                <input type="text" name="email" id="search" class="mt-1 p-2 border rounded-lg w-full" placeholder="example@xyz.com">
                <button type="submit" class="mt-2 bg-blue-500 text-white rounded-lg px-4 py-2 hover:bg-blue-600">Search</button>
            </div>
        </form>
        
        
    </div>
</div>
@endsection