<?php

namespace Rajentrivedi\LocalMail\Controllers;

use Illuminate\Http\Request;
use Rajentrivedi\LocalMail\Models\EmailMessage;

class EmailMessageController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('local-emails::index');
    }

     public function showByEmail(Request $request)
    {
        $email = $request->email;
        $emails = EmailMessage::whereJsonContains('to', $request->email)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('local-emails::main', compact('emails', 'email'));
    }


    public function downloadAttachment($path)
    {
        // Decode the path to handle any URL encoding
        $decodedPath = urldecode($path);
        // Security: Ensure the path is within the storage directory to prevent directory traversal
        $storagePath = storage_path('app/' . ltrim($decodedPath, '/'));
        $realPath = realpath($storagePath);
        
        // Check if file exists and is within storage directory
        if (!$realPath || !file_exists($realPath) || strpos($realPath, storage_path('app')) !== 0) {
            abort(404, 'File not found');
        }
        
        return response()->download($realPath, basename($realPath));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $emailMessage = EmailMessage::find($id);
        $emails = EmailMessage::whereJsonContains('to', $emailMessage?->to)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('local-emails::show', compact('emailMessage', 'emails'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
