@extends('layouts.app')

@section('title', 'Tanya Jawab (FAQ) - J-Cert Indonesia')

@section('content')
    <section class="section" style="background-color: var(--primary); color: var(--white); text-align: center; padding: 60px 0;">
        <div class="container">
            <h1 style="font-size: 36px; font-weight: 800; margin-bottom: 10px;">Pertanyaan Umum (FAQ)</h1>
            <p style="opacity: 0.8;">Temukan jawaban dari pertanyaan yang sering diajukan mengenai J-Cert.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if($faqs->isEmpty())
                <div style="text-align: center; color: var(--text-muted); padding: 40px;">Belum ada FAQ saat ini.</div>
            @else
                <div class="faq-list">
                    @foreach($faqs as $faq)
                        <div class="faq-item">
                            <h3 class="faq-q">Q: {{ $faq->question }}</h3>
                            <div class="faq-a">
                                {!! $faq->answer !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
