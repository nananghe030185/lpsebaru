@extends('frontend.layouts.master')

@section('description', $description)
@section('title', $title)

@section('css')
@endsection

@section('jumbotron')
@endsection

@section('main')
    @include('frontend.layouts.banner', ['title' => $title, 'description' => $description])

    <section class="wrapper !bg-[#ffffff]">
      <div class="container py-[4.5rem] xl:!py-24 lg:!py-24 md:!py-24">
        <div class="flex flex-wrap mx-[-15px] xl:mx-[-35px] lg:mx-[-20px]">
          <div class="xl:w-8/12 lg:w-8/12 w-full flex-[0_0_auto] px-[15px] max-w-full md:px-[20px] lg:px-[20px] xl:px-[35px]">
            <div class="blog single">
              <div class="card">
                <div class="card-body flex-[1_1_auto] p-[40px] xl:p-[2.8rem_3rem_2.8rem] lg:p-[2.8rem_3rem_2.8rem] md:p-[2.8rem_3rem_2.8rem]">
                  <div class="classic-view">
                    <article class="post mb-8">
                      <div class="relative mb-5">
                          <div class="tentang-kami">
                              <h2>Tentang Kami</h2>
                              <p><strong>Terakhir diperbarui: 16 Desember 2026</strong></p>

                              <section class="about-us py-5">
                                <div class="container">

                                    <!-- Header -->
                                    <div class="mb-5">
                                        <h1 class="fw-bold mb-3">Tentang LPSE Indonesia</h1>
                                        <p class="text-muted fs-5">
                                            Satu Platform untuk Mengakses Informasi Pengadaan Barang dan Jasa Pemerintah di Seluruh Indonesia.
                                        </p>
                                    </div>

                                    <!-- Profil -->
                                    <div class="row align-items-center mb-5">
                                        <div class="col-lg-12">
                                            <h3 class="fw-bold mb-3">Siapa Kami?</h3>
                                            <p class="text-muted text-justify">
                                                LPSE Indonesia merupakan platform digital yang dikembangkan
                                                untuk mengumpulkan, mengelola, dan menyajikan informasi
                                                tender serta pengadaan barang dan jasa pemerintah dari
                                                berbagai Layanan Pengadaan Secara Elektronik (LPSE)
                                                di seluruh wilayah Indonesia dalam satu basis data terintegrasi.
                                            </p>
                                            <p class="text-muted text-justify">
                                                Platform ini hadir untuk mempermudah masyarakat, pelaku
                                                usaha, penyedia barang dan jasa, konsultan, kontraktor,
                                                serta pihak-pihak yang berkepentingan dalam memperoleh
                                                informasi pengadaan pemerintah secara lebih praktis,
                                                cepat, dan terpusat.
                                            </p>
                                            <p class="text-muted text-justify">
                                                Dengan memanfaatkan teknologi pengumpulan dan pengolahan
                                                data, LPSE Indonesia berupaya menghadirkan akses informasi
                                                pengadaan yang lebih luas sehingga pengguna tidak perlu
                                                mengunjungi berbagai situs LPSE secara terpisah untuk
                                                mendapatkan informasi tender.
                                            </p>
                                        </div>
                                    </div>

                                    <hr class="my-5">

                                    <!-- Latar Belakang -->
                                    <div class="mb-5">
                                        <h3 class="fw-bold mb-3">Latar Belakang</h3>
                                        <p class="text-muted">
                                            Informasi pengadaan barang dan jasa pemerintah tersebar
                                            di berbagai portal LPSE yang dikelola oleh kementerian,
                                            lembaga, pemerintah provinsi, pemerintah kabupaten,
                                            dan pemerintah kota di seluruh Indonesia.
                                        </p>
                                        <p class="text-muted">
                                            Kondisi tersebut dapat menyulitkan pengguna yang ingin
                                            memantau peluang tender secara menyeluruh karena harus
                                            melakukan pencarian pada banyak portal yang berbeda.
                                        </p>
                                        <p class="text-muted">
                                            Berangkat dari kebutuhan tersebut, LPSE Indonesia dibangun
                                            sebagai sarana agregasi informasi yang mengintegrasikan
                                            data tender dari berbagai sumber LPSE ke dalam satu platform.
                                            Dengan demikian, proses pencarian, pemantauan, dan penelusuran
                                            informasi pengadaan dapat dilakukan secara lebih efisien.
                                        </p>
                                    </div>

                                    <hr class="my-5">

                                    <!-- Visi dan Misi -->
                                    <div class="row g-4 mb-5">
                                        <div class="col-md-6">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <div class="card-body p-4">
                                                    <h3 class="fw-bold mb-3">
                                                        <i class="bi bi-eye text-primary me-2"></i>
                                                        Visi Kami
                                                    </h3>
                                                    <p class="text-muted mb-0">
                                                        Menjadi platform informasi pengadaan barang dan
                                                        jasa pemerintah yang terintegrasi, informatif,
                                                        dan mudah diakses untuk mendukung keterbukaan
                                                        informasi serta meningkatkan kemudahan akses
                                                        peluang pengadaan di seluruh Indonesia.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <div class="card-body p-4">
                                                    <h3 class="fw-bold mb-3">
                                                        <i class="bi bi-bullseye text-primary me-2"></i>
                                                        Misi Kami
                                                    </h3>
                                                    <ul class="text-muted mb-0">
                                                        <li class="mb-2">
                                                            Mengintegrasikan informasi tender dari
                                                            berbagai portal LPSE di Indonesia.
                                                        </li>
                                                        <li class="mb-2">
                                                            Mempermudah pencarian dan pemantauan
                                                            informasi pengadaan pemerintah.
                                                        </li>
                                                        <li class="mb-2">
                                                            Menyajikan informasi secara sistematis,
                                                            terstruktur, dan mudah dipahami.
                                                        </li>
                                                        <li class="mb-2">
                                                            Mendukung akses informasi bagi pelaku
                                                            usaha dan masyarakat.
                                                        </li>
                                                        <li>
                                                            Mengembangkan teknologi informasi untuk
                                                            meningkatkan kualitas layanan platform.
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-5">

                                    <!-- Fitur -->
                                    <div class="mb-5">
                                        <h3 class="fw-bold mb-4">Apa yang Kami Sediakan?</h3>

                                        <div class="row g-4">

                                            <div class="col-md-4">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-body p-4">
                                                        <i class="bi bi-database fs-2 text-primary mb-3"></i>
                                                        <h5 class="fw-bold">Database Tender Terpusat</h5>
                                                        <p class="text-muted mb-0">
                                                            Mengumpulkan informasi tender dari berbagai
                                                            LPSE dalam satu basis data sehingga lebih
                                                            mudah diakses dan ditelusuri.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-body p-4">
                                                        <i class="bi bi-search fs-2 text-primary mb-3"></i>
                                                        <h5 class="fw-bold">Pencarian Tender</h5>
                                                        <p class="text-muted mb-0">
                                                            Memudahkan pengguna mencari paket pengadaan
                                                            berdasarkan kata kunci, instansi, lokasi,
                                                            kategori, dan informasi lainnya.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-body p-4">
                                                        <i class="bi bi-globe-asia-australia fs-2 text-primary mb-3"></i>
                                                        <h5 class="fw-bold">Cakupan Nasional</h5>
                                                        <p class="text-muted mb-0">
                                                            Menghadirkan informasi pengadaan dari
                                                            berbagai wilayah Indonesia dalam satu
                                                            platform terintegrasi.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-body p-4">
                                                        <i class="bi bi-clock-history fs-2 text-primary mb-3"></i>
                                                        <h5 class="fw-bold">Pemantauan Informasi</h5>
                                                        <p class="text-muted mb-0">
                                                            Membantu pengguna memantau perkembangan
                                                            informasi paket tender dan pengadaan
                                                            berdasarkan data yang tersedia.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-body p-4">
                                                        <i class="bi bi-building fs-2 text-primary mb-3"></i>
                                                        <h5 class="fw-bold">Informasi Instansi</h5>
                                                        <p class="text-muted mb-0">
                                                            Memudahkan penelusuran informasi pengadaan
                                                            berdasarkan kementerian, lembaga, dan
                                                            pemerintah daerah.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-body p-4">
                                                        <i class="bi bi-link-45deg fs-2 text-primary mb-3"></i>
                                                        <h5 class="fw-bold">Akses Sumber Resmi</h5>
                                                        <p class="text-muted mb-0">
                                                            Menyediakan referensi menuju sumber informasi
                                                            resmi LPSE agar pengguna dapat melakukan
                                                            verifikasi dan memperoleh informasi lebih lanjut.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <hr class="my-5">

                                    <!-- Manfaat -->
                                    <div class="mb-5">
                                        <h3 class="fw-bold mb-3">Siapa yang Dapat Memanfaatkan LPSE Indonesia?</h3>
                                        <p class="text-muted">
                                            LPSE Indonesia ditujukan bagi berbagai kalangan yang
                                            membutuhkan informasi pengadaan barang dan jasa pemerintah,
                                            antara lain:
                                        </p>

                                        <ul class="text-muted">
                                            <li class="mb-2">
                                                <strong>Kontraktor dan Penyedia Jasa Konstruksi:</strong>
                                                mencari peluang pekerjaan konstruksi di berbagai wilayah.
                                            </li>
                                            <li class="mb-2">
                                                <strong>Konsultan:</strong>
                                                memperoleh informasi peluang pengadaan jasa konsultansi.
                                            </li>
                                            <li class="mb-2">
                                                <strong>Pelaku Usaha dan UMKM:</strong>
                                                menemukan peluang pengadaan barang dan jasa pemerintah.
                                            </li>
                                            <li class="mb-2">
                                                <strong>Akademisi dan Peneliti:</strong>
                                                memperoleh data dan informasi untuk kebutuhan penelitian
                                                serta analisis pengadaan.
                                            </li>
                                            <li>
                                                <strong>Masyarakat Umum:</strong>
                                                mendapatkan kemudahan dalam mengakses informasi pengadaan
                                                pemerintah.
                                            </li>
                                        </ul>
                                    </div>

                                    <hr class="my-5">

                                    <!-- Komitmen -->
                                    <div class="mb-5">
                                        <h3 class="fw-bold mb-3">Komitmen Kami</h3>
                                        <p class="text-muted">
                                            Kami berkomitmen untuk terus mengembangkan LPSE Indonesia
                                            sebagai platform informasi yang mengutamakan kemudahan akses,
                                            kualitas penyajian data, dan pengembangan teknologi.
                                        </p>
                                        <p class="text-muted">
                                            Kami memahami bahwa kualitas dan ketepatan informasi
                                            merupakan hal penting bagi pengguna. Oleh karena itu,
                                            pengembangan sistem dan pengelolaan data akan terus
                                            ditingkatkan sesuai dengan kemampuan dan sumber data
                                            yang tersedia.
                                        </p>
                                    </div>

                                    <hr class="my-5">

                                    <!-- Disclaimer -->
                                    <div class="alert alert-light border mb-5">
                                        <h5 class="fw-bold mb-2">
                                            <i class="bi bi-info-circle text-primary me-2"></i>
                                            Informasi dan Disclaimer
                                        </h5>
                                        <p class="text-muted mb-0">
                                            LPSE Indonesia merupakan platform independen yang berfungsi
                                            sebagai agregator informasi pengadaan barang dan jasa
                                            pemerintah. Platform ini bukan merupakan bagian dari,
                                            serta tidak mewakili secara resmi, Lembaga Kebijakan
                                            Pengadaan Barang/Jasa Pemerintah (LKPP), kementerian,
                                            lembaga, maupun instansi pemerintah penyelenggara LPSE,
                                            kecuali dinyatakan secara tertulis sebaliknya.
                                            Informasi yang ditampilkan bersumber dari portal LPSE
                                            terkait dan dapat mengalami keterlambatan pembaruan,
                                            perubahan, atau perbedaan dengan informasi terbaru pada
                                            sumber aslinya. Untuk keperluan resmi, pengguna disarankan
                                            melakukan verifikasi langsung melalui portal LPSE sumber.
                                        </p>
                                    </div>

                                    <!-- Closing -->
                                    <div class="text-center py-4">
                                        <h3 class="fw-bold mb-3">
                                            Temukan Peluang Pengadaan di Seluruh Indonesia
                                        </h3>
                                        <p class="text-muted mb-4">
                                            Akses informasi tender dengan lebih mudah melalui
                                            LPSE Indonesia. Satu platform, informasi pengadaan
                                            dari berbagai wilayah Indonesia.
                                        </p>
                                        <a href="/tender" class="btn btn-primary btn-lg px-4">
                                            <i class="fa fa-search me-2"></i>
                                            Jelajahi Tender
                                        </a>
                                    </div>

                                </div>
                            </section>

                              <hr>

                              <p class="text-center">
                                  <strong>© 2026 LPSE Indonesia. All Rights Reserved.</strong>
                              </p>

                          </div>

                      </div>
                      <!-- /.post-content -->
                      @include('frontend.layouts.share')
                      <!-- /.post-footer -->
                    </article>
                    <!-- /.post -->
                  </div>
                </div>
                <!-- /.card-body -->
              </div>
              <!-- /.card -->
            </div>
            </div>
          <!-- /column -->
          @include('frontend.layouts.sidebar')
          <!-- /column .sidebar -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container -->
    </section>
@endsection

@section('script')
@endsection