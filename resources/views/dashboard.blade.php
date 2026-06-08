@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = session('central_user', []);
        $workspace = session('central_workspace');
    @endphp
    <h2 style="margin-top:0;">Inventory dashboard</h2>
    <p style="color:#475569;line-height:1.6;">{{ config('extension.description') }}</p>

    <div style="margin-top:24px;padding:20px;background:#f8fafc;border-radius:16px;">
        <strong>Signed in as:</strong> {{ $user['name'] ?? $user['email'] ?? 'Unknown' }}<br>
        <strong>Email:</strong> {{ $user['email'] ?? 'n/a' }}<br>
        @if (is_array($workspace))
            <strong>Workspace:</strong> {{ $workspace['name'] ?? $workspace['slug'] ?? 'Unknown' }}
        @endif
    </div>

    <pre style="margin-top:16px;background:#0f172a;color:#e2e8f0;padding:16px;border-radius:12px;overflow:auto;font-size:12px;">{{ json_encode(['user' => $user, 'workspace' => $workspace], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
@endsection
