@extends('layouts.app_new')

@section('title', 'Beranda - J-Cert Indonesia Terbaru')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-11">
        
        <div class="hero-banner p-4 p-md-5 mb-4 position-relative text-center shadow-sm" 
             style="background: linear-gradient(135deg, #ffffff 0%, #fff0f5 100%); border-top: 4px solid #7cd1f9;">
            
            <div class="row align-items-center">
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    <img src="https://images.unsplash.com/photo-1503899036084-c55cdd92da26?auto=format&fit=crop&q=80&w=400" 
                         alt="Fuji Mount & Pagoda" 
                         class="img-fluid rounded-circle shadow-sm" 
                         style="width: 180px; height: 180px; object-fit: cover; border: 4px solid #fff;">
                </div>
                
                <div class="col-md-8 text-md-start ps-md-4">
                    <h3 class="fw-bold text-uppercase" style="color: #2b4c7e; letter-spacing: 0.5px;">
                        Ayo Segera Daftar<br>Ujian Kemampuan Bahasa Jepang
                    </h3>
                    
                    <div class="my-2 fs-4 fw-bold">
                        <span style="color: #d9534f; font-style: italic;">J</span>-cert
                    </div>
                    
                    <div class="mt-3 p-3 bg-white rounded border">
                        <span class="badge bg-danger mb-2">LOKASI UJIAN :</span>
                        <h6 class="fw-bold mb-1 text-dark">LPK YAYASAN JABUNG MAKMUR PERKASA</h6>
                        <p class="mb-0 text-muted small">
                            JL. NURULHUDA NO. 26, BANTARGEBANG, BEKASI
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="schedule-box bg-white p-3 text-center my-4">
            <div class="row align-items-center g-2">
                <div class="col-sm-3 col-md-2 text-center text-sm-end">
                    <i class="fa-solid fa-pen-to-square text-muted fa-3x"></i>
                </div>
                <div class="col-sm-9 col-md-10 text-sm-start ps-sm-3">
                    <h5 class="fw-bold text-uppercase text-secondary mb-1" style="letter-spacing: 1px;">
                        Jadwal Test Yang Akan Datang
                    </h5>
                    <div class="fs-4">
                        <span class="text-danger fw-bold">Minggu, 19 Januari 2025</span>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection