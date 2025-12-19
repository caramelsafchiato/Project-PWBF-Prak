@extends('layouts.lte.main')

@section('content')

{{-- 2. HEADER RSHP UNAIR --}}
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <div class="d-flex align-items-center justify-content-between p-3" style="background: linear-gradient(to right, #fefefe, #f2f6ff); border-bottom: 3px solid #0b2d57;">
                    <img src="{{ asset('images/logo-unair-biru.png') }}" alt="Logo UNAIR" style="max-width: 100px;">
                    <h1 class="text-center flex-grow-1 mx-3" style="font-size: 1.8rem; line-height: 1.4; color: #0b2d57; margin: 0;">
                        UNIVERSITAS AIRLANGGA<br>RUMAH SAKIT HEWAN PENDIDIKAN
                    </h1>
                    <img src="{{ asset('images/logo-rshp.png') }}" alt="Logo RSHP" style="max-width: 127px;">
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 3. CONTENT VISI MISI --}}
<div class="app-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-10">

                <div class="section mb-5">
                    <h1 class="text-center" style="color: #0b2d57; font-size: 26px; margin-bottom: 30px;">VISI, MISI DAN TUJUAN</h1>
                    
                    {{-- Card: Pendahuluan --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h2 class="card-title" style="color: #17457f; font-size: 1.5rem;">Pendahuluan</h2>
                            <p class="mb-0 text-center mx-auto" style="max-width: 800px;">
                                Rumah Sakit Hewan Pendidikan (RSHP) Universitas Airlangga dalam melaksanakan tugas dan fungsinya, 
                                mempunyai visi dan misi.
                            </p>
                        </div>
                    </div>

                    {{-- Card: VISI --}}
                    <div class="card card-outline card-primary shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h2 class="card-title text-white" style="font-size: 1.5rem;"><i class="bi bi-lightbulb-fill me-2"></i> VISI</h2>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">
                                Menjadi Rumah Sakit Hewan Pendidikan terkemuka di tingkat nasional dan internasional dalam pemberian pelayanan paripurna, 
                                pendidikan, dan penelitian di bidang kesehatan hewan, yang unggul dan mandiri serta bermartabat berdasarkan moral, agama, etika 
                                dengan tetap berorientasi pada kesejahteraan masyarakat.
                            </p>
                        </div>
                    </div>

                    {{-- Card: MISI --}}
                    <div class="card card-outline card-info shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h2 class="card-title text-white" style="font-size: 1.5rem;"><i class="bi bi-list-task me-2"></i> MISI</h2>
                        </div>
                        <div class="card-body">
                            <ol>
                                <li>Menyelenggarakan fungsi pelayanan terintegrasi, bermutu dan mengutamakan keselamatan dan kesehatan pasien (klien).</li>
                                <li>Menyelenggarakan pendidikan dan pelatihan terintegrasi bidang kedokteran hewan dan kesehatan lainnya untuk menghasilkan lulusan atau tenaga kesehatan yang kompeten di bidangnya.</li>
                                <li>Melakukan penelitian terintegrasi berbasis pada keunggulan bidang kedokteran hewan dan kesehatan lainnya yang berorientasi pada produk inovasi.</li>
                                <li>Menjadi pusat rujukan pelayanan kedokteran hewan dan kesehatan lain yang unggul.</li>
                                <li>Mengembangkan manajemen rumah sakit hewan yang produktif, efisien, bermutu, dan berbasis kinerja.</li>
                            </ol>
                        </div>
                    </div>

                    {{-- Card: TUJUAN --}}
                    <div class="card card-outline card-success shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h2 class="card-title text-white" style="font-size: 1.5rem;"><i class="bi bi-bullseye me-2"></i> TUJUAN</h2>
                        </div>
                        <div class="card-body">
                            <p>Menjadi Rumah Sakit Hewan yang adaptif, kreatif dan proaktif terhadap tuntutan perkembangan ilmu pengetahuan dan teknologi di bidang pengobatan kesehatan hewan.</p>
                            <p class="mb-0">Menjadi Rumah Sakit Hewan mandiri yang bertatakelola baik.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection