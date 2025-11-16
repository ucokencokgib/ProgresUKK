@extends('layouts.app')
@section('title', 'Kontak — Nexora')
@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <h2 class="h3 fw-semibold mb-3 text-center">Hubungi Kami</h2>
                <p class="text-muted text-center mb-4">Form ini belum terhubung ke backend.</p>
                <form action="javascript:void(0)" class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" placeholder="Nama Anda">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="email@domain.com">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Pesan</label>
                        <textarea class="form-control" rows="4" placeholder="Tulis pesan..."></textarea>
                    </div>
                    <div class="col-12 text-center">
                        <button class="btn btn-primary px-4" type="button">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
