@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">Pengaturan</h1>
    </div>
</div>

<div class="content-card">
    <h2 class="card-title" style="margin-bottom: 16px;">Profil akun</h2>

    <div class="form-group" style="max-width: 600px;">
        <label class="form-label">Nama pemilik</label>
        <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly style="background-color: #FAF8F5;">
    </div>

    <div class="form-group" style="max-width: 600px;">
        <label class="form-label">Email login</label>
        <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly style="background-color: #FAF8F5;">
    </div>

    <div class="border-top-divider">
        <h3 style="font-size: 15px; font-weight: 700; color: #1C1815; margin-bottom: 16px;">Ganti password</h3>

        <form method="POST" action="{{ route('settings.password') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Password saat ini</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label">Password baru</label>
                <input type="password" name="new_password" class="form-control" minlength="8" required>
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi password baru</label>
                <input type="password" name="new_password_confirmation" class="form-control" minlength="8" required>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-primary">Ganti password</button>
            </div>
        </form>
    </div>
</div>
@endsection
