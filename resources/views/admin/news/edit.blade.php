@extends('admin.layouts.app')

@section('title', 'Edit Berita')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.news.index') }}">Informasi Terkini</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Berita</h3>
                    </div>
                    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="form-group">
                                <label for="judul">Judul Berita</label>
                                <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $news->judul) }}" required>
                                @error('judul')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="tanggal_publikasi">Tanggal Publikasi</label>
                                <input type="date" name="tanggal_publikasi" id="tanggal_publikasi" class="form-control @error('tanggal_publikasi') is-invalid @enderror" value="{{ old('tanggal_publikasi', $news->tanggal_publikasi) }}" required>
                                @error('tanggal_publikasi')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="isi_berita">Isi Berita</label>
                                <textarea name="isi_berita" id="isi_berita" rows="6" class="form-control @error('isi_berita') is-invalid @enderror" required>{{ old('isi_berita', $news->isi_berita) }}</textarea>
                                @error('isi_berita')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="d-block">Gambar Saat Ini</label>
                                @if($news->gambar)
                                    <img src="{{ asset('berita/' . $news->gambar) }}" alt="{{ $news->judul }}" class="img-thumbnail mb-2" style="max-height: 120px; object-fit: cover;">
                                @else
                                    <p class="text-muted small mb-2">Tidak ada gambar.</p>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="gambar">Ganti Gambar (opsional, JPG / PNG, maksimal 40MB)</label>
                                <div class="custom-file">
                                    <input type="file" name="gambar" id="gambar" class="custom-file-input @error('gambar') is-invalid @enderror" accept="image/jpeg,image/png">
                                    <label class="custom-file-label" for="gambar">Pilih file</label>
                                    @error('gambar')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                            <a href="{{ route('admin.news.index') }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
