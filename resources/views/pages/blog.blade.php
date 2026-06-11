@extends('layouts.app')
@section('title', 'Blog')
@section('content')
<x-breadcrumb><li class="breadcrumb-item active">Blog</li></x-breadcrumb>
@foreach(['Pentingnya UI/UX bagi Pemula', 'Teknik Editing Video 2026', 'Belajar Laravel dari Nol'] as $art)
<div class="mb-3">
    <x-card title="{{ $art }}">
        Menjelaskan wawasan mendalam mengenai tren teknologi dan desain terkini di tahun 2026.
        <x-slot:footer><x-button variant="primary" label="Baca Selengkapnya" /></x-slot:footer>
    </x-card>
</div>
@endforeach
@endsection
