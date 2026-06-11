@extends('layouts.app')
@section('title', 'Tentang')

@section('content')

<x-breadcrumb><li class="breadcrumb-item active">Tentang</li></x-breadcrumb>


<x-notification
    type="info"
    message="Kenali lebih dekat profil dan perjalanan saya di bidang teknologi dan kreativitas." />

<div class="row align-items-center mb-5">
    <div class="col-md-8">
        <h1 class="display-4 fw-bold text-accent">Tentang Saya</h1>
        <p class="fs-4">Mahasiswi Teknik Informatika</p>
        <p class="text-muted">
            Saya memiliki minat di bidang Video Editing, Graphic Design,
            dan Web Development. Saya senang menggabungkan kreativitas
            visual dengan teknologi untuk menghasilkan karya yang menarik
            dan bermanfaat.
        </p>
    </div>

    <div class="col-md-4 text-center">
        <div
            class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
            style="width:150px; height:150px; font-size:4rem;">
            👤
        </div>
    </div>
</div>

<div class="row g-4">

    <div class="col-md-4">
        <x-card title="Pendidikan">
            Saat ini menempuh pendidikan di Program Studi Teknik Informatika
            Universitas Muhammadiyah Bandung.
            <x-slot:footer>
                <x-badge color="primary" text="UM Bandung" />
            </x-slot:footer>
        </x-card>
    </div>

    <div class="col-md-4">
        <x-card title="Bidang Minat">
            Fokus pada pengembangan web menggunakan Laravel serta
            desain visual untuk kebutuhan digital.
            <x-slot:footer>
                <x-badge color="success" text="Web Development" />
            </x-slot:footer>
        </x-card>
    </div>

    <div class="col-md-4">
        <x-card title="Kreativitas">
            Aktif dalam kegiatan editing video, desain grafis,
            dan pembuatan konten kreatif.
            <x-slot:footer>
                <x-badge color="warning" text="Creative Design" />
            </x-slot:footer>
        </x-card>
    </div>

</div>

@endsection
