@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<x-breadcrumb><li class="breadcrumb-item active">Beranda</li></x-breadcrumb>
<x-notification type="success" message="Data berhasil disimpan!" />

<x-notification type="danger" message="Terjadi kesalahan saat memproses data." />

<x-notification type="warning" message="Periksa kembali informasi yang Anda masukkan." />

<x-notification type="info" message="Halo! Saya Melani, siap mengubah ide Anda menjadi realitas visual." />


<div class="row align-items-center mb-5">
    <div class="col-md-7">
        <h1 class="display-4 fw-bold text-accent">Melani Anggraena</h1>
        <p class="fs-4">Video Editor & Graphic Designer</p>
        <p class="text-muted">Mahasiswi Teknik Informatika yang fokus pada pengembangan web dan estetika digital.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <x-card title="Visual Creative">
            Berpengalaman dalam mengolah konten video menjadi cerita yang menarik dan desain grafis yang komunikatif.
            <x-slot:footer><x-badge color="primary" text="Editing & Design" /></x-slot:footer>
        </x-card>
    </div>
    <div class="col-md-4">
        <x-card title="Web Development">
            Membangun aplikasi web dengan Laravel dan Bootstrap, memastikan performa dan keindahan UI berjalan seimbang.
            <x-slot:footer><x-badge color="success" text="Fullstack Ready" /></x-slot:footer>
        </x-card>
    </div>
    <div class="col-md-4">
        <x-card title="Freelance Services">
            Siap membantu kebutuhan konten kreatif Anda dengan pendekatan profesional dan solutif.
            <x-slot:footer><x-badge color="warning" text="Available" /></x-slot:footer>
        </x-card>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const toggleBtn = document.getElementById('theme-toggle');
    const html = document.documentElement;

    // Load tema tersimpan
    const savedTheme = localStorage.getItem('theme') || 'light';
    html.setAttribute('data-bs-theme', savedTheme);
    updateButtonText(savedTheme);

    toggleBtn.addEventListener('click', () => {
        const currentTheme = html.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';

        html.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);

        updateButtonText(newTheme);
    });

    function updateButtonText(theme) {
        if (theme === 'light') {
            toggleBtn.innerHTML = '🌙 Dark Mode';
        } else {
            toggleBtn.innerHTML = '☀️ Light Mode';
        }
    }
</script>
@endpush
