@extends('layouts.app')

@section('title', 'Sekolah & Organisasi Terakreditasi - J-Cert Indonesia')

@section('content')
    <section class="section" style="background-color: var(--primary); color: var(--white); text-align: center; padding: 60px 0;">
        <div class="container">
            <h1 style="font-size: 36px; font-weight: 800; margin-bottom: 10px;">Sekolah & Organisasi Terakreditasi</h1>
            <p style="opacity: 0.8;">Daftar lembaga pendidikan dan organisasi di Indonesia yang terakreditasi secara resmi untuk menyelenggarakan pelatihan atau ujian J-Cert.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if($schools->isEmpty())
                <div style="text-align: center; color: var(--text-muted); padding: 40px;">Belum ada lembaga terakreditasi yang terdaftar saat ini.</div>
            @else
                <div class="schools-grid">
                    @foreach($schools as $school)
                        <div class="school-card">
                            @if($school->logo)
                                <img src="{{ asset('storage/' . $school->logo) }}" alt="{{ $school->name }}" class="school-logo">
                            @else
                                <div class="school-logo" style="display:flex; align-items:center; justify-content:center; background-color:var(--bg-light); border-radius: 50%; width: 80px; height: 80px; margin: 0 auto 15px; color:var(--text-muted); font-weight:bold;">Logo</div>
                            @endif
                            <h3 class="school-name">{{ $school->name }}</h3>
                            <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 15px;">{{ $school->description }}</p>
                            @if($school->url)
                                <a href="{{ $school->url }}" target="_blank" class="school-url">Kunjungi Website &rarr;</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
