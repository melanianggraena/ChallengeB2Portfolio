@extends('layouts.app')
@section('title', 'Kontak')
@section('content')
<x-breadcrumb><li class="breadcrumb-item active">Kontak</li></x-breadcrumb>
<x-notification type="warning" message="Hubungi saya untuk kolaborasi proyek atau pertanyaan lebih lanjut." />
<x-card title="Hubungi Saya">
    <form>
        <div class="mb-3"><label>Email Anda</label><input type="email" class="form-control"></div>
        <div class="mb-3"><label>Pesan Anda</label><textarea class="form-control"></textarea></div>
        <x-button variant="primary" label="Kirim Email" />
    </form>
</x-card>
@endsection
