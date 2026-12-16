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
                {{-- <figure class="card-img-top">
                    <img src="./assets/img/photos/b1.jpg" alt="image">
                </figure> --}}
                <div class="card-body flex-[1_1_auto] p-[40px] xl:p-[2.8rem_3rem_2.8rem] lg:p-[2.8rem_3rem_2.8rem] md:p-[2.8rem_3rem_2.8rem]">
                  <div class="classic-view">
                    <article class="post mb-8">
                      <div class="relative mb-5">
                        <h2 class="h1 !mb-4 !leading-[1.3]">Syarat dan Ketentuan Penggunaan LPSE Indonesia</h2>
                        <p>diperbarui: 15 Desember 2026</p> 

<p>Selamat datang di LPSE Indonesia. Dengan mengakses dan menggunakan website LPSE Indonesia, Anda dianggap telah membaca, memahami, dan menyetujui seluruh Syarat dan Ketentuan Penggunaan yang tercantum dalam halaman ini.</p>

<p>LPSE Indonesia merupakan platform informasi dan agregasi data tender pengadaan barang/jasa pemerintah yang bertujuan untuk memudahkan masyarakat, penyedia barang/jasa, konsultan, kontraktor, peneliti, dan pihak berkepentingan lainnya dalam memperoleh informasi tender dari berbagai Layanan Pengadaan Secara Elektronik (LPSE) di seluruh Indonesia melalui satu platform terpusat.</p>

                        <h3 class="h2 !mb-4">1. Definisi</h3>
                        <p>Dalam Syarat dan Ketentuan ini, istilah berikut memiliki pengertian:</p>
<ol>
    <li><strong>LPSE Indonesia:</strong> Platform digital yang menyediakan layanan agregasi dan penyajian informasi tender pengadaan barang/jasa pemerintah dari berbagai LPSE di Indonesia.</li>
    <li><strong>Pengguna:</strong> Setiap individu atau badan hukum yang mengakses, menggunakan, atau memanfaatkan layanan website LPSE Indonesia.</li>
    <li><strong>Data Tender:</strong> Informasi mengenai paket pengadaan barang/jasa pemerintah, termasuk nama paket, kode tender, instansi, satuan kerja, nilai pagu, HPS, metode pemilihan, tahapan tender, lokasi pekerjaan, dan informasi terkait lainnya.</li>
    <li><strong>Sumber Data:</strong> Website LPSE, sistem pengadaan elektronik pemerintah, atau sumber informasi publik lainnya yang menjadi referensi pengumpulan data.</li>
    <li><strong>Layanan:</strong> Seluruh fitur dan informasi yang disediakan melalui website LPSE Indonesia, termasuk namun tidak terbatas pada pencarian data tender, penyaringan informasi, dan penyajian perkembangan proses tender.</li>
</ol>


<h3 class="h2 !mb-4">2. Ruang Lingkup Layanan</h3>
LPSE Indonesia menyediakan layanan berupa:

Pengumpulan informasi tender dari berbagai LPSE di seluruh Indonesia.

Pengintegrasian data tender ke dalam satu database terpusat.

Penyajian informasi tender berdasarkan instansi, lokasi, kategori pekerjaan, nilai pagu, tahun anggaran, dan kriteria lainnya.

Penyediaan fasilitas pencarian dan penyaringan data tender.

Penyajian informasi perkembangan dan tahapan proses tender berdasarkan data yang tersedia.

Penyediaan informasi pendukung untuk kebutuhan analisis pasar pengadaan barang/jasa pemerintah.

LPSE Indonesia berfungsi sebagai platform informasi dan bukan sebagai penyelenggara proses pemilihan penyedia barang/jasa pemerintah.
<h3 class="h2 !mb-4">3. Sumber dan Keakuratan Data</h3>
Informasi tender yang ditampilkan pada LPSE Indonesia diperoleh dari berbagai sumber LPSE dan sumber informasi publik terkait pengadaan barang/jasa pemerintah.

LPSE Indonesia berupaya menyajikan data secara akurat, relevan, dan terkini berdasarkan informasi yang tersedia dari sumber data.

Perbedaan waktu pengambilan data, perubahan informasi pada sumber asli, gangguan sistem, maupun keterbatasan akses dapat menyebabkan keterlambatan pembaruan informasi.

LPSE Indonesia tidak menjamin bahwa seluruh informasi yang ditampilkan selalu lengkap, akurat, dan mutakhir.

Pengguna disarankan untuk melakukan verifikasi terhadap informasi tender melalui website LPSE atau sistem pengadaan resmi yang menjadi sumber data sebelum mengambil keputusan.

Informasi yang ditampilkan pada LPSE Indonesia tidak menggantikan dokumen resmi pengadaan maupun pengumuman resmi dari instansi penyelenggara.
<h3 class="h2 !mb-4">4. Ketentuan Penggunaan</h3>
Pengguna diperbolehkan menggunakan layanan LPSE Indonesia untuk tujuan:

Mencari dan memperoleh informasi tender pemerintah.

Melakukan pemantauan peluang pengadaan barang/jasa.

Melakukan penelitian, kajian, dan analisis pasar pengadaan.

Memanfaatkan data untuk kebutuhan pendidikan, akademik, dan pengembangan usaha.

Mengakses informasi publik sesuai dengan ketentuan peraturan perundang-undangan.

Dalam menggunakan layanan, pengguna wajib:

Menggunakan website secara bertanggung jawab dan sesuai dengan hukum yang berlaku.

Tidak melakukan tindakan yang dapat mengganggu stabilitas, keamanan, dan kinerja sistem.

Tidak menggunakan layanan untuk aktivitas penipuan, manipulasi, atau tindakan melanggar hukum.

Tidak melakukan akses tidak sah terhadap database, server, maupun sistem internal website.

Tidak menyebarkan informasi yang menyesatkan dengan mengatasnamakan LPSE Indonesia.

Tidak melakukan pengambilan data secara otomatis (scraping) yang berlebihan sehingga mengganggu ketersediaan layanan.
<h3 class="h2 !mb-4">5. Hak Kekayaan Intelektual</h3>
Nama, logo, desain antarmuka, struktur database, sistem aplikasi, dan elemen pengembangan website LPSE Indonesia merupakan bagian dari kekayaan intelektual pengelola, kecuali dinyatakan lain.

Informasi tender yang berasal dari website LPSE atau sumber pemerintah tetap mengacu pada ketentuan dan hak penggunaan dari masing-masing sumber.

Pengguna tidak diperkenankan menyalin, memodifikasi, mendistribusikan, atau memperjualbelikan bagian dari sistem dan konten milik LPSE Indonesia untuk kepentingan komersial tanpa izin tertulis dari pengelola.

Penggunaan kembali informasi publik wajib memperhatikan ketentuan hukum yang berlaku dan mencantumkan sumber informasi apabila diperlukan.
<h3 class="h2 !mb-4">6. Batasan Tanggung Jawab</h3>
LPSE Indonesia merupakan platform independen yang menyediakan layanan agregasi dan penyajian informasi tender.

LPSE Indonesia bukan bagian dari, bukan merupakan representasi resmi, dan tidak mengatasnamakan LKPP maupun seluruh instansi penyelenggara LPSE, kecuali terdapat pernyataan kerja sama atau penunjukan resmi.

LPSE Indonesia tidak memiliki kewenangan untuk menentukan pemenang tender, mengubah hasil tender, mengatur proses pengadaan, maupun memengaruhi keputusan instansi pemerintah.

Pengelola tidak bertanggung jawab atas kerugian yang timbul akibat penggunaan informasi yang tidak diverifikasi melalui sumber resmi.

Pengelola tidak menjamin website selalu tersedia tanpa gangguan, termasuk akibat pemeliharaan sistem, gangguan jaringan, kegagalan server, atau keadaan di luar kendali pengelola.

Segala keputusan bisnis, investasi, penawaran, atau tindakan lainnya yang diambil berdasarkan informasi dari website merupakan tanggung jawab masing-masing pengguna.
<h3 class="h2 !mb-4">7. Privasi dan Perlindungan Data</h3>
LPSE Indonesia menghormati privasi pengguna dan berupaya melindungi informasi yang diberikan selama menggunakan layanan.

Informasi yang dapat dikumpulkan meliputi:

Informasi akun pengguna apabila tersedia fitur registrasi.

Alamat IP dan informasi perangkat atau browser.

Data aktivitas penggunaan website.

Informasi lain yang diberikan secara sukarela oleh pengguna.

Informasi tersebut dapat digunakan untuk meningkatkan kualitas layanan, menjaga keamanan sistem, melakukan analisis penggunaan website, serta mendukung pengembangan fitur.

Pengelolaan data pribadi dilakukan dengan memperhatikan ketentuan peraturan perundang-undangan mengenai perlindungan data pribadi di Indonesia.

Untuk informasi lebih lanjut, pengguna dapat membaca halaman Privacy Policy (Kebijakan Privasi)
<h3 class="h2 !mb-4">8. Tautan ke Website Pihak Ketiga</h3>
Website LPSE Indonesia dapat menyediakan tautan menuju website LPSE, sistem pengadaan pemerintah, dan website pihak ketiga lainnya.

Pengelola tidak memiliki kendali penuh atas konten, kebijakan privasi, ketersediaan, maupun keamanan website pihak ketiga tersebut. Pengguna diharapkan membaca ketentuan penggunaan masing-masing website sebelum memanfaatkan layanan yang tersedia.
<h3 class="h2 !mb-4">9. Perubahan Layanan dan Ketentuan</h3>
Pengelola berhak melakukan perubahan, penambahan, pengurangan, atau penghentian sebagian maupun seluruh fitur layanan.

Pengelola dapat memperbarui Syarat dan Ketentuan ini sewaktu-waktu sesuai kebutuhan operasional dan perkembangan peraturan.

Setiap perubahan akan dipublikasikan melalui halaman ini dengan mencantumkan tanggal pembaruan terakhir.

Pengguna disarankan untuk memeriksa halaman ini secara berkala.
<h3 class="h2 !mb-4">10. Penangguhan dan Pembatasan Akses</h3>
Pengelola berhak membatasi, menangguhkan, atau menghentikan akses pengguna apabila ditemukan indikasi:

Penyalahgunaan layanan.

Aktivitas yang mengancam keamanan sistem.

Pelanggaran terhadap Syarat dan Ketentuan.

Aktivitas yang bertentangan dengan hukum dan peraturan yang berlaku.
<h3 class="h2 !mb-4">11. Hukum yang Berlaku</h3>
Syarat dan Ketentuan ini tunduk pada hukum dan peraturan perundang-undangan yang berlaku di Republik Indonesia, termasuk ketentuan mengenai informasi dan transaksi elektronik serta perlindungan data pribadi.

Apabila terjadi perselisihan terkait penggunaan layanan, para pihak akan mengupayakan penyelesaian secara musyawarah terlebih dahulu. Apabila tidak tercapai kesepakatan, penyelesaian dilakukan sesuai mekanisme hukum yang berlaku di Indonesia.
<h3 class="h2 !mb-4">12. Kontak dan Informasi Pengelola</h3>
Apabila pengguna memiliki pertanyaan, masukan, laporan kesalahan data, atau keluhan terkait layanan LPSE Indonesia, silakan menghubungi pengelola melalui informasi kontak berikut:

Website: LPSE Indonesia

Alamat Website: https://lpseindonesia.com

Email: admin@lpseindonesia.com


Dengan menggunakan website LPSE Indonesia, pengguna menyatakan telah membaca, memahami, dan menyetujui Syarat dan Ketentuan Penggunaan ini.

© 2026 LPSE Indonesia. All Rights Reserved.
                      </div>
                      <!-- /.post-content -->
                      <div class="post-footer xl:flex xl:!flex-row xl:!justify-between lg:flex lg:!flex-row lg:!justify-between md:flex md:!flex-row md:!justify-between !items-center !mt-8">
                        <div>
                          <ul class="pl-0 list-none tag-list  !mb-0">
                            <li class="mt-0 mb-[0.45rem] mr-[0.2rem] inline-block"><a href="#" class="btn btn-soft-ash btn-sm !rounded-[50rem] flex items-center hover:translate-y-[-0.15rem] hover:shadow-[0_0.25rem_0.75rem_rgba(30,34,40,.05)] before:not-italic before:content-['#'] before:font-normal before:pr-[0.2rem]">Still Life</a></li>
                            <li class="mt-0 mb-[0.45rem] mr-[0.2rem] inline-block"><a href="#" class="btn btn-soft-ash btn-sm !rounded-[50rem] flex items-center hover:translate-y-[-0.15rem] hover:shadow-[0_0.25rem_0.75rem_rgba(30,34,40,.05)] before:not-italic before:content-['#'] before:font-normal before:pr-[0.2rem]">Urban</a></li>
                            <li class="mt-0 mb-[0.45rem] mr-[0.2rem] inline-block"><a href="#" class="btn btn-soft-ash btn-sm !rounded-[50rem] flex items-center hover:translate-y-[-0.15rem] hover:shadow-[0_0.25rem_0.75rem_rgba(30,34,40,.05)] before:not-italic before:content-['#'] before:font-normal before:pr-[0.2rem]">Nature</a></li>
                          </ul>
                        </div>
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