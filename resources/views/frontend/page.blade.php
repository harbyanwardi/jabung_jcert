@extends('layouts.app')

@section('title', $page->title . ' - J-Cert Indonesia')

@section('content')
    <div class="page-container">
        <div class="page-header">
            <h1 class="page-title">{{ $page->title }}</h1>
        </div>
        
        <div class="page-body">
            {!! $page->content !!}
        </div>
    </div>
@endsection
