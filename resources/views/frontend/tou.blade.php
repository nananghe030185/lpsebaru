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
                        
                        <div class="container py-1">
                            <div class="row justify-content-center justify-between">
                                <div class="col-lg-10">
                                    <!-- Header -->
                                    <div class="mb-2">
                                        <h1 class="fw-bold mb-3">Terms of Use</h1>
                                        <h5 class="text-muted">Syarat dan Ketentuan Penggunaan LPSE Indonesia</h5>
                                        <p class="text-muted small mb-0">
                                            Terakhir diperbarui: 16 Desember 2026
                                        </p>
                                        <hr class="mt-1">
                                    </div>

                                    <!-- Introduction -->
                                    <section class="mb-1">
                                        <p>
                                            Selamat datang di <strong>LPSE Indonesia</strong>.
                                            Dengan mengakses dan menggunakan website LPSE Indonesia,
                                            Anda dianggap telah membaca, memahami, dan menyetujui
                                            seluruh Syarat dan Ketentuan Penggunaan yang berlaku.
                                        </p>
                                        <p>
                                            Syarat dan Ketentuan ini mengatur penggunaan layanan,
                                            akses informasi, serta pemanfaatan data pengadaan
                                            barang/jasa pemerintah yang disajikan melalui platform
                                            LPSE Indonesia.
                                        </p>
                                    </section>

                                    <!-- 1 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">1. Tentang LPSE Indonesia</h5>
                                        <p>
                                            LPSE Indonesia merupakan platform digital independen
                                            yang bertujuan untuk mengumpulkan, mengintegrasikan,
                                            mengelola, dan menyajikan informasi tender serta
                                            pengadaan barang/jasa pemerintah dari berbagai
                                            Layanan Pengadaan Secara Elektronik (LPSE) di seluruh
                                            Indonesia ke dalam satu database terpusat.
                                        </p>
                                        <p>
                                            Platform ini dikembangkan untuk mempermudah masyarakat,
                                            penyedia barang/jasa, pelaku usaha, konsultan, peneliti,
                                            dan pihak berkepentingan lainnya dalam memperoleh
                                            informasi pengadaan pemerintah secara lebih mudah,
                                            cepat, dan terstruktur.
                                        </p>
                                        <p>
                                            LPSE Indonesia bukan merupakan lembaga pemerintah,
                                            bukan penyelenggara sistem pengadaan elektronik
                                            pemerintah, serta tidak menggantikan fungsi maupun
                                            kewenangan LKPP, LPSE, SPSE, atau instansi pemerintah
                                            terkait.
                                        </p>
                                    </section>

                                    <!-- 2 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">2. Sumber dan Keakuratan Data</h5>
                                        <p>
                                            Informasi tender yang ditampilkan pada LPSE Indonesia
                                            diperoleh dari sumber informasi pengadaan elektronik
                                            yang tersedia secara publik pada berbagai portal LPSE
                                            di Indonesia.
                                        </p>
                                        <p>Data yang dikumpulkan dapat mencakup:</p>
                                        <ul>
                                            <li>Nama dan kode paket tender.</li>
                                            <li>Nama instansi dan satuan kerja.</li>
                                            <li>Lokasi pekerjaan.</li>
                                            <li>Pagu anggaran dan Harga Perkiraan Sendiri (HPS).</li>
                                            <li>Metode pemilihan penyedia.</li>
                                            <li>Jenis pengadaan dan kualifikasi usaha.</li>
                                            <li>Tahapan dan status tender.</li>
                                            <li>Jadwal pelaksanaan tender.</li>
                                            <li>Informasi lain yang tersedia pada sumber data.</li>
                                        </ul>
                                        <p>
                                            LPSE Indonesia berupaya menyajikan informasi secara
                                            akurat dan terkini melalui proses pengumpulan dan
                                            pembaruan data secara berkala.
                                        </p>
                                        <p>
                                            Meskipun demikian, LPSE Indonesia tidak menjamin bahwa
                                            seluruh informasi selalu lengkap, akurat, mutakhir,
                                            atau bebas dari kesalahan teknis. Perubahan informasi
                                            pada portal sumber dapat menyebabkan perbedaan atau
                                            keterlambatan pembaruan data pada platform ini.
                                        </p>
                                        <p>
                                            Pengguna disarankan untuk melakukan verifikasi terhadap
                                            informasi penting melalui portal LPSE atau SPSE resmi
                                            yang menjadi sumber data.
                                        </p>
                                    </section>

                                    <!-- 3 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">3. Penggunaan Informasi</h5>
                                        <p>
                                            Pengguna diperbolehkan mengakses dan memanfaatkan
                                            informasi yang tersedia di LPSE Indonesia untuk tujuan:
                                        </p>
                                        <ul>
                                            <li>Memantau peluang tender dan pengadaan pemerintah.</li>
                                            <li>Melakukan pencarian dan identifikasi paket pekerjaan.</li>
                                            <li>Melakukan analisis pasar pengadaan barang/jasa pemerintah.</li>
                                            <li>Melakukan penelitian, kajian, dan kegiatan akademis.</li>
                                            <li>Mendukung pengambilan keputusan bisnis dan perencanaan usaha.</li>
                                            <li>Keperluan informasi dan dokumentasi lainnya yang tidak bertentangan dengan hukum.</li>
                                        </ul>
                                        <p>
                                            Penggunaan informasi harus tetap memperhatikan
                                            ketentuan hukum yang berlaku serta hak dan ketentuan
                                            dari masing-masing sumber data.
                                        </p>
                                    </section>

                                    <!-- 4 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">4. Larangan Penggunaan</h5>
                                        <p>Pengguna dilarang untuk:</p>
                                        <ol>
                                            <li>Menggunakan platform untuk kegiatan yang melanggar hukum dan peraturan perundang-undangan.</li>
                                            <li>Melakukan tindakan yang dapat mengganggu stabilitas, keamanan, dan ketersediaan layanan website.</li>
                                            <li>Melakukan akses tidak sah, manipulasi, eksploitasi, atau upaya perusakan terhadap sistem dan database.</li>
                                            <li>Melakukan scraping, crawling, atau pengambilan data secara berlebihan yang dapat mengganggu kinerja server tanpa izin dari pengelola.</li>
                                            <li>Menggunakan informasi untuk penipuan, manipulasi, pemalsuan, atau tindakan yang merugikan pihak lain.</li>
                                            <li>Mengklaim data atau informasi yang berasal dari LPSE Indonesia sebagai data resmi yang diterbitkan atau disahkan oleh pemerintah.</li>
                                            <li>Menyebarluaskan informasi dengan cara yang menyesatkan atau menghilangkan konteks sumber informasi.</li>
                                        </ol>
                                    </section>

                                    <!-- 5 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">5. Hak Kekayaan Intelektual</h5>
                                        <ol>
                                            <li>
                                                Desain website, tata letak, struktur database,
                                                sistem aplikasi, kode program, logo, identitas
                                                visual, dan komponen pengembangan LPSE Indonesia
                                                merupakan hak milik pengelola LPSE Indonesia
                                                atau pihak yang memberikan hak penggunaannya.
                                            </li>
                                            <li>
                                                Informasi pengadaan yang berasal dari portal
                                                LPSE dan instansi pemerintah tetap mengacu pada
                                                sumber serta ketentuan hak penggunaan masing-masing.
                                            </li>
                                            <li>
                                                Nama, logo, merek, dan identitas visual instansi
                                                pemerintah maupun portal LPSE tetap menjadi hak
                                                masing-masing pemiliknya.
                                            </li>
                                            <li>
                                                Pengguna tidak diperbolehkan menyalin, memodifikasi,
                                                memperjualbelikan, atau mendistribusikan komponen
                                                website yang merupakan kekayaan intelektual
                                                pengelola tanpa persetujuan tertulis.
                                            </li>
                                            <li>
                                                Penggunaan kembali informasi publik harus tetap
                                                memperhatikan atribusi dan mencantumkan sumber
                                                data apabila diperlukan.
                                            </li>
                                        </ol>
                                    </section>

                                    <!-- 6 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">6. Batasan Tanggung Jawab (Disclaimer)</h5>
                                        <p>
                                            LPSE Indonesia disediakan sebagai platform informasi
                                            dan referensi, bukan sebagai sumber penetapan atau
                                            pengesahan resmi informasi tender.
                                        </p>
                                        <p>Pengelola tidak bertanggung jawab atas:</p>
                                        <ul>
                                            <li>Kerugian yang timbul akibat penggunaan informasi yang tidak akurat, tidak lengkap, atau terlambat diperbarui.</li>
                                            <li>Keputusan bisnis atau keputusan lain yang diambil pengguna berdasarkan informasi pada website.</li>
                                            <li>Perubahan jadwal, persyaratan, nilai, status, maupun informasi tender pada portal sumber.</li>
                                            <li>Gangguan layanan akibat pemeliharaan sistem, gangguan jaringan, kegagalan server, atau keadaan di luar kendali pengelola.</li>
                                            <li>Perselisihan atau kerugian yang timbul dari hubungan antara pengguna dengan instansi pemerintah, penyedia, atau pihak ketiga.</li>
                                        </ul>
                                        <p>
                                            Segala keputusan dan tindakan yang didasarkan pada
                                            informasi dari LPSE Indonesia merupakan tanggung
                                            jawab pengguna sepenuhnya.
                                        </p>
                                    </section>

                                    <!-- 7 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">7. Tautan ke Website Pihak Ketiga</h5>
                                        <p>
                                            LPSE Indonesia dapat menyediakan tautan menuju
                                            website eksternal, termasuk portal LPSE dan SPSE
                                            resmi milik instansi pemerintah.
                                        </p>
                                        <p>
                                            Tautan tersebut disediakan untuk memudahkan pengguna
                                            melakukan verifikasi dan memperoleh informasi lebih
                                            lanjut.
                                        </p>
                                        <p>
                                            Pengelola tidak memiliki kendali atas isi, kebijakan
                                            privasi, keamanan, maupun ketersediaan website pihak
                                            ketiga. Penggunaan website eksternal sepenuhnya
                                            mengikuti syarat dan ketentuan masing-masing
                                            penyedia layanan.
                                        </p>
                                    </section>

                                    <!-- 8 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">8. Privasi dan Perlindungan Data</h5>
                                        <p>
                                            LPSE Indonesia menghormati privasi pengguna dan
                                            berupaya melindungi informasi yang diperoleh melalui
                                            penggunaan website.
                                        </p>
                                        <p>Informasi pengguna yang dikumpulkan, apabila ada,
                                            dapat digunakan untuk:</p>
                                        <ul>
                                            <li>Meningkatkan kualitas dan kinerja layanan.</li>
                                            <li>Menganalisis aktivitas penggunaan website.</li>
                                            <li>Menjaga keamanan dan mencegah penyalahgunaan sistem.</li>
                                            <li>Menyediakan fitur dan layanan yang lebih relevan.</li>
                                        </ul>
                                        <p>
                                            Pengelolaan informasi pribadi pengguna dilakukan
                                            sesuai dengan Kebijakan Privasi LPSE Indonesia
                                            dan peraturan perlindungan data pribadi yang
                                            berlaku di Indonesia.
                                        </p>
                                    </section>

                                    <!-- 9 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">9. Perubahan dan Penghentian Layanan</h5>
                                        <p>
                                            Pengelola berhak melakukan perubahan, pengembangan,
                                            pembaruan, pembatasan, maupun penghentian sebagian
                                            atau seluruh fitur layanan LPSE Indonesia sewaktu-waktu
                                            sesuai kebutuhan operasional.
                                        </p>
                                        <p>
                                            Pengelola juga berhak memperbarui Syarat dan
                                            Ketentuan ini. Setiap perubahan akan ditampilkan
                                            melalui halaman ini dengan mencantumkan tanggal
                                            pembaruan terbaru.
                                        </p>
                                        <p>
                                            Pengguna diharapkan memeriksa halaman ini secara
                                            berkala.
                                        </p>
                                    </section>

                                    <!-- 10 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">10. Hukum yang Berlaku</h5>
                                        <p>
                                            Syarat dan Ketentuan ini tunduk dan ditafsirkan
                                            berdasarkan hukum yang berlaku di Republik Indonesia.
                                        </p>
                                        <p>
                                            Setiap perselisihan yang timbul sehubungan dengan
                                            penggunaan platform LPSE Indonesia akan diselesaikan
                                            terlebih dahulu melalui musyawarah untuk mencapai
                                            kesepakatan. Apabila tidak tercapai kesepakatan,
                                            penyelesaian dilakukan sesuai dengan ketentuan
                                            hukum yang berlaku.
                                        </p>
                                    </section>

                                    <!-- 11 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">11. Persetujuan Pengguna</h5>
                                        <p>
                                            Dengan mengakses, menjelajahi, atau menggunakan
                                            layanan LPSE Indonesia, pengguna menyatakan bahwa:
                                        </p>
                                        <ol>
                                            <li>Telah membaca dan memahami Syarat dan Ketentuan Penggunaan ini.</li>
                                            <li>Bersedia mematuhi seluruh ketentuan yang berlaku.</li>
                                            <li>Memahami bahwa informasi tender yang tersedia merupakan hasil pengumpulan data dari sumber eksternal.</li>
                                            <li>Bersedia melakukan verifikasi pada portal resmi LPSE atau SPSE sebelum mengambil keputusan atau melakukan tindakan terkait proses pengadaan.</li>
                                        </ol>
                                        <p>
                                            Apabila pengguna tidak menyetujui ketentuan ini,
                                            pengguna disarankan untuk tidak menggunakan
                                            layanan LPSE Indonesia.
                                        </p>
                                    </section>

                                    <!-- 12 -->
                                    <section class="mb-4">
                                        <h5 class="fw-bold">12. Kontak dan Informasi Pengelola</h5>
                                        <p>
                                            Apabila terdapat pertanyaan, laporan kesalahan data,
                                            permintaan koreksi informasi, atau hal lain terkait
                                            penggunaan LPSE Indonesia, pengguna dapat
                                            menghubungi pengelola melalui informasi kontak
                                            yang tersedia pada halaman Contact Us website
                                            LPSE Indonesia.
                                        </p>
                                    </section>

                                    <!-- Footer -->
                                    <div class="border-top pt-4 mt-5">
                                        <h5 class="fw-bold">LPSE Indonesia</h5>
                                        <p class="text-muted mb-2">
                                            Satu Platform untuk Informasi Tender Seluruh Indonesia.
                                        </p>
                                        <p class="text-muted">
                                            Membantu Anda menemukan, memantau, dan menganalisis
                                            peluang pengadaan barang dan jasa pemerintah secara
                                            lebih mudah dan terintegrasi.
                                        </p>
                                        <small class="text-muted">
                                            &copy; {{ date('Y') }} LPSE Indonesia. All Rights Reserved.
                                        </small>
                                    </div>

                                </div>
                            </div>
                        </div>

                      </div>
                      <!-- /.post-content -->
                      <div class="post-footer xl:flex xl:!flex-row xl:!justify-between lg:flex lg:!flex-row lg:!justify-between md:flex md:!flex-row md:!justify-between !items-center !mt-8">
                        <div class="mb-0 xl:!mb-2 lg:!mb-2 md:!mb-2">
                          <div class="dropdown share-dropdown btn-group">
                            <button class="btn btn-sm btn-red text-white !bg-[#e2626b] border-[#e2626b] hover:text-white hover:bg-[#e2626b] hover:border-[#e2626b] focus:shadow-[rgba(92,140,229,1)] active:text-white active:bg-[#e2626b] active:border-[#e2626b] disabled:text-white disabled:bg-[#e2626b] disabled:border-[#e2626b] !rounded-[50rem] btn-icon btn-icon-start dropdown-toggle !mb-0 mr-0 hover:translate-y-[-0.15rem] hover:shadow-[0_0.25rem_0.75rem_rgba(30,34,40,0.15)]" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <i class="uil uil-share-alt mr-[0.3rem] text-[0.8rem] before:content-['\ecb0']"></i> Share </button>
                            <div class="dropdown-menu !shadow-[rgba(30,34,40,0.06)_0px_0px_25px_0px]">
                                <a class="dropdown-item text-[0.7rem] !p-[.25rem_1.15rem]" href="#"><i class="uil uil-twitter w-4 text-[0.8rem] pr-[0.4rem] align-[-.1rem] before:content-['\ed59']"></i>Twitter</a>
                                <a class="dropdown-item text-[0.7rem] !p-[.25rem_1.15rem]" href="#"><i class="uil uil-facebook-f w-4 text-[0.8rem] pr-[0.4rem] align-[-.1rem] before:content-['\eae2']"></i>Facebook</a>
                                <a class="dropdown-item text-[0.7rem] !p-[.25rem_1.15rem]" href="#"><i class="uil uil-linkedin w-4 text-[0.8rem] pr-[0.4rem] align-[-.1rem] before:content-['\ebd1']"></i>Linkedin</a>
                            </div>
                            <!--/.dropdown-menu -->
                          </div>
                          <!--/.share-dropdown -->
                        </div>
                      </div>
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
          @include('frontend.layouts.sidebar', ['categories' => $categories, 'popularpost' => $popularpost])
          <!-- /column .sidebar -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container -->
    </section>
@endsection

@section('script')
@endsection