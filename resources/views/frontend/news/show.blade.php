@extends('layouts.app_new')

@section('title', $news->title . ' - J-Cert Indonesia')

@section('content')
    <div class="page-container">
        <div class="page-header">
            <div style="font-size: 14px; color: var(--text-muted); margin-bottom: 10px;">
                {{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->format('d M Y') : $news->created_at->format('d M Y') }}
            </div>
            <h1 class="page-title">{{ $news->title }}</h1>
        </div>
        
        @if($news->image)
            <div style="margin-bottom: 30px; border-radius: var(--radius); overflow: hidden; max-height: 400px;">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" style="width: 100%; object-fit: cover;">
            </div>
        @endif
        
        <div class="page-body">
            {!! $news->content !!}
        </div>
        
        <div style="margin-top: 40px; border-top: 1px solid var(--border-color); padding-top: 20px;">
            <a href="{{ route('news.index', ['locale' => $current_locale]) }}" style="color: var(--secondary); font-weight: 600;">&larr; Kembali ke Berita</a>
        </div>
    </div>
@endsection
