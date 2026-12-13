@extends('layouts.app')

@section('content')
<div class="page-header-row">
    <div>
        <h1 class="page-title">About Developer</h1>
    </div>
</div>

<div class="credit-card" style="max-width: 560px; margin: 20px auto; text-align: center;">
    <div class="dev-profile-header" style="flex-direction: column; gap: 16px;">
        <img src="{{ asset('assets/img/developer.jpg') }}" alt="Bryan Gandarasa" class="dev-avatar-large" style="object-fit: cover;">
        <div>
            <h2 style="font-size: 22px; font-weight: 700; color: #1C1815; margin-bottom: 4px;">
                Bryan Gandarasa
            </h2>
            <div style="color: #8C827A; font-size: 14px;">
                bryangan18@gmail.com
            </div>
        </div>
    </div>

    <div style="margin-top: 20px; font-size: 14px; color: #3D3530; line-height: 1.7;">
        <p>Website ini dibuat sebagai proyek Kerja Praktik (KP) untuk membantu pencatatan stok dan bahan baku di oûtu cafe.</p>
    </div>
</div>
@endsection
