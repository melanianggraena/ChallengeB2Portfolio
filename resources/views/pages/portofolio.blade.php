@extends('layouts.app')
@section('title', 'Portofolio')
@section('content')
<x-breadcrumb><li class="breadcrumb-item active">Portofolio</li></x-breadcrumb>
<div class="row g-4">
    @php
    $proyek = [
        ['judul' => 'Website Desa Citimun', 'kat' => 'Web Dev', 'desc' => 'Sistem informasi desa berbasis Laravel.'],
        ['judul' => 'Aplikasi Quizzif', 'kat' => 'Mobile App', 'desc' => 'Game edukasi kuis untuk anak sekolah.'],
        ['judul' => 'Brand Identity Coffee', 'kat' => 'Graphic Design', 'desc' => 'Desain logo dan brosur untuk brand lokal.']
    ];
    @endphp
    @foreach($proyek as $p)
    <div class="col-md-4">
        <x-card title="{{ $p['judul'] }}">
            {{ $p['desc'] }}
            <x-slot:footer>
                <x-badge color="info" text="{{ $p['kat'] }}" />
                <x-button variant="outline-primary" label="Lihat Proyek" />
            </x-slot:footer>
        </x-card>
    </div>
    @endforeach
</div>
@endsection
