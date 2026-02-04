@extends('partials.layout')
@section('title', 'Homepage')
@section('content')
    <!-- Customers -->
    <div class="slider-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                </div> 
            </div> 
        </div> 
    </div> 

    <!-- Description -->
    <div id="layanan" class="tabs">
        <div class="container">
            <div class="row" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 20px;">
                <div class="col-lg-12">
                    <div class="above-heading">Layanan Kami</div>
                    <h2 class="h2-heading">Nikmati kemudahan layanan surat menyurat secara online tanpa perlu datang ke
                        kantor desa.</h2>
                </div> <!-- end of col -->

                <!-- Card 1 -->
                <div class="card" style="width: 300px;">
                    <div class="card-image"
                        style="display: flex; justify-content: center; align-items: center; padding: 20px;">
                        <img src="{{asset('fn/images/writing.png')}}" alt="alternative"
                            style="max-width: 200px; height: auto; margin-left: 30px;">
                    </div>
                    <div class="card-body" style="text-align: center;">
                        <a href="{{route('Halamansurat')}}" class="card-title">
                            <h4>Buat Surat</h4>
                        </a>
                        <p>Layanan pengajuan/membuat surat resmi untuk warga Desa Kumantan </p>
                    </div>
                </div>
                <!-- Card 2 -->
                @auth
                    <div class="card" style="width: 300px;">
                        <div class="card-image"
                            style="display: flex; justify-content: center; align-items: center; padding: 20px;">
                            <img src="{{asset('fn/images/writing1.png')}}" alt="alternative"
                                style="max-width: 200px; height: auto; margin-left: 50px;">
                        </div>

                        <div class="card-body text-center">
                            <a href="{{ route('InformasiSurat') }}" class="card-title">
                                <h4>Informasi Surat</h4>
                            </a>
                            <p>Halaman ini untuk mengecek informasi surat menyurat Anda</p>
                        </div>
                    </div>
                @endauth
                <!-- Card 3 -->
                <div class="card" style="width: 300px;">
                    <div class="card-image"
                        style="display: flex; justify-content: center; align-items: center; padding: 20px;">
                        <img src="{{ asset('fn/images/whatsapp4.png') }}" alt="alternative"
                            style="max-width: 200px; height: auto;">
                    </div>
                    <div class="card-body" style="text-align: center;">
                        <a class="card-title">
                            <h4>Pelaporan</h4>
                        </a>
                        <p>
                            Kami menyediakan layanan untuk melakukan pelaporan ketika ada gangguan dalam proses surat
                            menyurat
                            Anda.<br>

                            @auth
                                <!-- Kalau user sudah login -->
                                <a href="https://wa.me/6282247452264?text=Halo%20Admin,%20saya%20ingin%20melaporkan%20surat%20saya"
                                    target="_blank" style="color: green; font-weight: bold;">
                                    Kunjungi WhatsApp
                                </a>
                            @else
                                <!-- Kalau user belum login -->
                                <a href="{{ route('login') }}" style="color: green; font-weight: bold;">
                                    Kunjungi WhatsApp
                                </a>
                            @endauth
                        </p>

                        <!-- WhatsApp Float Button -->
                        <div class="whatsapp-float">
                            @auth
                                <a href="https://wa.me/6282247452264?text=Halo%20Admin,%20saya%20ingin%20melaporkan%20surat%20saya"
                                    target="_blank" class="whatsapp-btn">
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="whatsapp-btn">
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
    </div> 
    </div> 
    <!-- Details -->
    <div id="details" class="basic-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="text-container" style="text-align: center;">
                        <h2>SEJARAH DESA KUMANTAN</h2>
                        <p>Desa Maju Sejahtera oleh para pejuang kemerdekaan yang
                            ingin membangun kehidupan yang lebih baik. Nama "Maju Sejahtera" dipilih sebagai harapan agar
                            desa
                            ini terus berkembang dan penduduknya hidup sejahtera.

                            Seiring berjalannya waktu, desa ini berkembang menjadi salah satu desa percontohan di kabupaten
                            dengan berbagai inovasi dalam pelayanan publik dan pembangunan berkelanjutan.</p>

                    </div> <!-- end of text-container -->
                </div> <!-- end of col -->
                <div class="col-lg-6">
                    <div class="image-container">
                        <img class="img-fluid" src="{{asset('fn/images/Gambardesa1.jpg')}}" alt="alternative">
                    </div> <!-- end of image-container -->
                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of basic-1 -->
    <!-- end of details -->

    <!-- Features -->
    <div id="features" class="tabs" style="margin-top:-200px;">
        <div class="container">
            {{-- <div class="row">
                <div class="col-lg-12">
                    <div class="above-heading">PROFIL</div>
                    <h2 class="h2-heading">Tentang Desa Kumantan</h2>
                    <p class="p-heading">Desa Maju Sejahtera didirikan pada tahun 1945 oleh para pejuang kemerdekaan yang
                        ingin membangun kehidupan yang lebih baik. Nama "Maju Sejahtera" dipilih sebagai harapan agar desa
                        ini terus berkembang dan penduduknya hidup sejahtera.

                        Seiring berjalannya waktu, desa ini berkembang menjadi salah satu desa percontohan di kabupaten
                        dengan berbagai inovasi dalam pelayanan publik dan pembangunan berkelanjutan.</p>
                </div> <!-- end of col -->
            </div> <!-- end of row --> --}}
            <div class="row">
                <div class="col-lg-12">

                    <!-- Tabs Links -->
                    <ul class="nav nav-tabs" id="argoTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="nav-tab-1" data-toggle="tab" href="#tab-1" role="tab"
                                aria-controls="tab-1" aria-selected="true"><i class="fas fa-list"></i>VISI</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="nav-tab-2" data-toggle="tab" href="#tab-2" role="tab"
                                aria-controls="tab-2" aria-selected="false"><i
                                    class="fas fa-envelope-open-text"></i>MISI</a>
                        </li>
                    </ul>
                    <!-- end of tabs links -->

                    <!-- Tabs Content -->
                    <div class="tab-content" id="argoTabsContent">

                        <!-- Tab -->
                        <div class="tab-pane fade show active" id="tab-1" role="tabpanel" aria-labelledby="tab-1">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="image-container">
                                        <img class="img-fluid" src="{{ asset('fn/images/Gambardesa.jpg') }}" alt="alternative"
                                            width="1000" height="712">
                                    </div>
                                    <!-- end of image-container -->
                                </div> <!-- end of col -->
                                <div class="col-lg-6">
                                    <div class="text-container" style="text-align: center;">
                                        <H3>VISI DESA KUMANTAN</H3>
                                        <i>"TERWUJUDNYA MASYARAKAT KUMANTAN YANG ADIL, SEJAHTERA, UNGGUL DAN BERAKHLAK
                                            DENGAN TATA KELOLA PEMERINTAHAN YANG TRANSPARAN, AKUNTABEL, MELALUI KERJA SAMA
                                            DAN
                                            SEMANGAT GOTONG ROYONG"
                                        </i>
                                    </div> <!-- end of text-container -->
                                </div> <!-- end of col -->
                            </div> <!-- end of row -->
                        </div> <!-- end of tab-pane -->
                        <!-- end of tab -->

                        <!-- Tab -->
                        <div class="tab-pane fade" id="tab-2" role="tabpanel" aria-labelledby="tab-2">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="image-container">
                                        <img class="img-fluid" src="{{ asset('fn/images/Gambardesa2.jpg') }}"
                                            alt="alternative" width="1000" height="712">
                                    </div>
                                </div> <!-- end of col -->

                                <div class="col-lg-6">
                                    <div class="text-container" style="text-align: center;">
                                        <ol>
                                            <H3>MISI DESA KUMANTAN</H3>
                                            <li><i>KESEIMBANGAN PEMBANGUNAN EKONOMI, DAN INFRASTRUKTUR DENGAN MEMANFAATKAN
                                                    SEMUA POTENSI</i></li>
                                            <li><i>TERCIPTANYA KESEJAHTERAAN YANG BERKEADILAN</i></li>
                                            <li><i>PEMENUHAN KEBUTUHAN DASAR MASYARAKAT KUMANTAN</i></li>
                                            <li><i>KEMUDAHAN AKSES TERHADAP LAPANGAN PEKERJAAN DAN KETERHUBUNGAN WILAYAH</i>
                                            </li>
                                            <li><i>TATA KELOLA PEMERINTAHAN YANG BERSIH DAN PELAYANAN DESA YANG RAMAH</i>
                                            </li>
                                            <li><i>PELATIHAN PEMUDA PUTUS SEKOLAH SERTA SARANA OLAHRAGA YANG MEMADAI</i>
                                            </li>
                                            <li><i>PEMBENTUKAN LEMBAGA AMIL ZAKAT DESA KUMANTAN</i></li>
                                        </ol>
                                    </div>

                                    {{-- <p>Campaigns monitoring is a feature we've developed since the beginning because
                                        it's at the core of Tivo and basically to any marketing activity focused on
                                        results.</p>
                                    <ul class="list-unstyled li-space-lg">
                                        <li class="media">
                                            <i class="fas fa-square"></i>
                                            <div class="media-body">Easily plan campaigns and schedule their starting
                                                date</div>
                                        </li>
                                        <li class="media">
                                            <i class="fas fa-square"></i>
                                            <div class="media-body">Start campaigns and follow their evolution closely
                                            </div>
                                        </li>
                                        <li class="media">
                                            <i class="fas fa-square"></i>
                                            <div class="media-body">Evaluate campaign results and optimize future
                                                actions</div>
                                        </li>
                                    </ul>
                                    <a class="btn-solid-reg popup-with-move-anim" href="#details-lightbox-2">LIGHTBOX</a>
                                    --}}
                                </div> <!-- end of text-container -->
                            </div> <!-- end of col -->
                        </div> <!-- end of row -->
                    </div> <!-- end of tab-pane -->
                </div> <!-- end of tab content -->
            </div> <!-- end of col -->
        </div> <!-- end of row -->
    </div> <!-- end of container -->
    </div> <!-- end of tabs -->
    <!-- end of features -->
@endsection
