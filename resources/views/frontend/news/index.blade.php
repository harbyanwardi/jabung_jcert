@extends('layouts.app_new')

@section('title', 'Berita & Pengumuman - J-Cert Indonesia')

@section('content')
    <section class="section" style="background-color: var(--primary); color: var(--white); text-align: center; padding: 60px 0;">
        <div class="container">
            <h1 style="font-size: 36px; font-weight: 800; margin-bottom: 10px;">Berita & Pengumuman</h1>
            <p style="opacity: 0.8;">Ikuti update dan informasi terbaru seputar pelaksanaan J-Cert di Indonesia.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if($news->isEmpty())
                <div style="text-align: center; color: var(--text-muted); padding: 40px;">Belum ada berita terbaru saat ini.</div>
            @else
                <div class="news-grid">
                    @foreach($news as $item)
                        <div class="news-card">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="news-img">
                            @else
                                <div class="news-img" style="display:flex; align-items:center; justify-content:center; color:var(--text-muted); font-weight:500;">J-Cert News</div>
                            @endif
                            <div class="news-content">
                                <div class="news-date">{{ $item->published_at ? \Carbon\Carbon::parse($item->published_at)->format('d M Y') : $item->created_at->format('d M Y') }}</div>
                                <h3 class="news-title">{{ $item->title }}</h3>
                                <p class="news-summary">{{ Str::limit(strip_tags($item->summary ?? $item->content), 120) }}</p>
                                <a href="{{ route('news.show', ['locale' => $current_locale, 'slug' => $item->slug]) }}" class="news-link">Baca Selengkapnya &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div style="margin-top: 40px; display: flex; justify-content: center;">
                    {{ $news->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
