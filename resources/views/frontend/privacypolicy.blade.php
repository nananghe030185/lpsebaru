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
                          <div class="privacy-policy">
                              <h2>Privacy Policy (Kebijakan Privasi)</h2>
                              <p><strong>Terakhir diperbarui: 16 Desember 2026</strong></p>

                              <p>
                                  Selamat datang di <strong>LPSE Indonesia</strong>. Kami menghargai privasi
                                  dan keamanan informasi setiap pengguna yang mengakses website kami.
                                  Kebijakan Privasi ini menjelaskan bagaimana LPSE Indonesia mengumpulkan,
                                  menggunakan, menyimpan, mengelola, dan melindungi informasi pengguna
                                  dalam rangka menyediakan layanan informasi dan agregasi data tender
                                  pengadaan barang/jasa pemerintah dari berbagai LPSE di seluruh Indonesia.
                              </p>

                              <p>
                                  Dengan mengakses dan menggunakan website LPSE Indonesia, Anda dianggap
                                  telah membaca dan memahami Kebijakan Privasi ini. Apabila Anda tidak
                                  menyetujui kebijakan ini, Anda dapat menghentikan penggunaan layanan kami.
                              </p>

                              <h4>1. Tentang LPSE Indonesia</h4>

                              <p>
                                  LPSE Indonesia merupakan platform digital yang menyediakan layanan
                                  pengumpulan, pengolahan, integrasi, dan penyajian informasi tender
                                  pengadaan barang/jasa pemerintah dari berbagai Layanan Pengadaan
                                  Secara Elektronik (LPSE) di seluruh Indonesia ke dalam satu database
                                  terpusat.
                              </p>

                              <p>
                                  Platform ini bertujuan mempermudah masyarakat, penyedia barang/jasa,
                                  kontraktor, konsultan, peneliti, dan pihak berkepentingan lainnya
                                  dalam mencari, memantau, serta menganalisis informasi peluang tender
                                  pemerintah.
                              </p>

                              <p>
                                  LPSE Indonesia merupakan platform agregasi informasi independen
                                  dan bukan merupakan bagian dari atau representasi resmi LKPP maupun
                                  instansi penyelenggara LPSE, kecuali dinyatakan secara resmi.
                              </p>

                              <h4>2. Informasi yang Kami Kumpulkan</h4>

                              <p>
                                  Dalam menyediakan layanan, LPSE Indonesia dapat mengumpulkan beberapa
                                  jenis informasi berikut:
                              </p>

                              <h5>A. Informasi Pengguna</h5>

                              <p>
                                  Apabila website menyediakan fitur registrasi atau akun pengguna,
                                  informasi yang dapat dikumpulkan meliputi:
                              </p>

                              <ul>
                                  <li>Nama lengkap pengguna.</li>
                                  <li>Alamat email.</li>
                                  <li>Nama perusahaan atau organisasi, apabila diberikan.</li>
                                  <li>Nomor telepon, apabila diberikan.</li>
                                  <li>Informasi akun dan kredensial autentikasi yang disimpan secara aman.</li>
                                  <li>Informasi lain yang secara sukarela diberikan oleh pengguna.</li>
                              </ul>

                              <h5>B. Informasi Teknis dan Aktivitas Pengguna</h5>

                              <p>
                                  Ketika pengguna mengakses website, sistem dapat mengumpulkan informasi
                                  teknis secara otomatis, antara lain:
                              </p>

                              <ul>
                                  <li>Alamat Internet Protocol (IP).</li>
                                  <li>Jenis dan versi browser yang digunakan.</li>
                                  <li>Sistem operasi dan jenis perangkat.</li>
                                  <li>Tanggal dan waktu akses website.</li>
                                  <li>Halaman yang dikunjungi.</li>
                                  <li>Alamat website perujuk (referrer).</li>
                                  <li>Aktivitas pencarian dan penggunaan fitur website.</li>
                                  <li>Informasi log server untuk kebutuhan keamanan dan pemeliharaan sistem.</li>
                              </ul>

                              <h5>C. Informasi Tender dan Pengadaan</h5>

                              <p>
                                  LPSE Indonesia mengumpulkan dan mengolah informasi tender yang
                                  tersedia dari berbagai website LPSE dan sumber informasi publik
                                  terkait pengadaan barang/jasa pemerintah.
                              </p>

                              <p>Informasi tersebut dapat meliputi:</p>

                              <ul>
                                  <li>Kode dan nama paket tender.</li>
                                  <li>Nama kementerian, lembaga, pemerintah daerah, atau instansi.</li>
                                  <li>Nama satuan kerja (Satker).</li>
                                  <li>Lokasi pekerjaan.</li>
                                  <li>Nilai pagu anggaran dan Harga Perkiraan Sendiri (HPS).</li>
                                  <li>Metode pemilihan penyedia.</li>
                                  <li>Jenis dan kategori pengadaan.</li>
                                  <li>Jadwal dan tahapan proses tender.</li>
                                  <li>Informasi penyedia atau peserta tender sepanjang tersedia secara publik.</li>
                                  <li>Informasi hasil pemilihan dan pemenang tender sepanjang tersedia secara publik.</li>
                                  <li>Informasi pendukung lainnya yang tersedia pada sumber data.</li>
                              </ul>

                              <p>
                                  Data tender tersebut diperoleh dari sumber informasi yang tersedia
                                  untuk publik. LPSE Indonesia tidak bermaksud mengumpulkan informasi
                                  pribadi yang bersifat rahasia atau mengakses data yang tidak memiliki
                                  dasar akses yang sah.
                              </p>

                              <h4>3. Sumber Informasi</h4>

                              <p>
                                  Informasi yang dikelola LPSE Indonesia dapat diperoleh melalui:
                              </p>

                              <ul>
                                  <li>Website resmi Layanan Pengadaan Secara Elektronik (LPSE).</li>
                                  <li>Sistem informasi pengadaan barang/jasa pemerintah.</li>
                                  <li>Portal informasi pengadaan pemerintah yang tersedia untuk publik.</li>
                                  <li>Informasi yang diberikan secara langsung oleh pengguna.</li>
                                  <li>Sumber informasi lain yang relevan dan dapat diakses secara sah.</li>
                              </ul>

                              <p>
                                  Pengumpulan informasi dilakukan untuk kepentingan integrasi dan
                                  penyajian data tender dalam satu platform sehingga pengguna dapat
                                  memperoleh informasi secara lebih mudah dan efisien.
                              </p>

                              <h4>4. Tujuan Penggunaan Informasi</h4>

                              <p>
                                  Informasi yang dikumpulkan digunakan untuk beberapa tujuan berikut:
                              </p>

                              <ol>
                                  <li>Menyediakan layanan pencarian informasi tender dari berbagai LPSE di Indonesia.</li>
                                  <li>Mengintegrasikan data tender ke dalam satu database terpusat.</li>
                                  <li>Menyajikan informasi tender berdasarkan instansi, wilayah, tahun anggaran, dan kategori pekerjaan.</li>
                                  <li>Mendukung pemantauan peluang pengadaan barang/jasa pemerintah.</li>
                                  <li>Menyediakan informasi pendukung untuk analisis pasar dan kegiatan bisnis.</li>
                                  <li>Meningkatkan kualitas, performa, dan pengalaman pengguna website.</li>
                                  <li>Mendeteksi serta mencegah aktivitas yang berpotensi mengganggu keamanan sistem.</li>
                                  <li>Melakukan evaluasi dan pengembangan fitur layanan.</li>
                                  <li>Menanggapi pertanyaan, kritik, saran, dan pengaduan pengguna.</li>
                              </ol>

                              <h4>5. Penggunaan Cookies</h4>

                              <p>
                                  Website LPSE Indonesia dapat menggunakan cookies atau teknologi
                                  serupa untuk mendukung fungsi dan kenyamanan penggunaan website.
                              </p>

                              <p>Cookies dapat digunakan untuk:</p>

                              <ul>
                                  <li>Menyimpan informasi sesi login pengguna.</li>
                                  <li>Mempertahankan preferensi dan pengaturan pengguna.</li>
                                  <li>Meningkatkan performa dan pengalaman navigasi website.</li>
                                  <li>Mendukung analisis statistik penggunaan website apabila fitur tersebut diaktifkan.</li>
                              </ul>

                              <p>
                                  Pengguna dapat mengatur atau menonaktifkan cookies melalui pengaturan
                                  browser masing-masing. Namun, beberapa fitur website mungkin tidak
                                  dapat berfungsi secara optimal apabila cookies dinonaktifkan.
                              </p>

                              <h4>6. Penyimpanan dan Keamanan Informasi</h4>

                              <p>
                                  LPSE Indonesia berupaya menjaga keamanan informasi yang dikelola
                                  melalui penerapan langkah-langkah pengamanan teknis dan organisasi
                                  yang sesuai dengan kebutuhan sistem.
                              </p>

                              <p>Langkah pengamanan dapat mencakup:</p>

                              <ul>
                                  <li>Pembatasan hak akses terhadap database dan sistem administrasi.</li>
                                  <li>Penggunaan autentikasi untuk akses ke area tertentu.</li>
                                  <li>Pengamanan komunikasi data menggunakan HTTPS/SSL.</li>
                                  <li>Pemantauan aktivitas sistem dan pencatatan log keamanan.</li>
                                  <li>Pembaruan sistem dan pemeliharaan perangkat lunak.</li>
                                  <li>Pencadangan (backup) database secara berkala.</li>
                              </ul>

                              <p>
                                  Kami berupaya mencegah akses, perubahan, pengungkapan, kehilangan,
                                  atau penyalahgunaan informasi tanpa hak. Namun, tidak ada sistem
                                  elektronik yang dapat menjamin keamanan secara mutlak.
                              </p>

                              <h4>7. Pengungkapan dan Pembagian Informasi</h4>

                              <p>
                                  LPSE Indonesia tidak menjual atau memperjualbelikan data pribadi
                                  pengguna kepada pihak lain.
                              </p>

                              <p>
                                  Informasi pengguna dapat diungkapkan atau dibagikan secara terbatas
                                  dalam kondisi berikut:
                              </p>

                              <ul>
                                  <li>
                                      <strong>Penyedia layanan teknis:</strong>
                                      Kepada penyedia hosting, server, infrastruktur teknologi, atau
                                      layanan pendukung yang diperlukan untuk menjalankan website.
                                  </li>
                                  <li>
                                      <strong>Kewajiban hukum:</strong>
                                      Apabila diwajibkan berdasarkan peraturan perundang-undangan
                                      atau permintaan yang sah dari instansi berwenang.
                                  </li>
                                  <li>
                                      <strong>Keamanan sistem:</strong>
                                      Apabila diperlukan untuk menyelidiki, mencegah, atau menangani
                                      aktivitas yang berpotensi melanggar hukum maupun mengancam
                                      keamanan layanan.
                                  </li>
                                  <li>
                                      <strong>Persetujuan pengguna:</strong>
                                      Apabila pengguna memberikan persetujuan untuk tujuan pembagian
                                      informasi tertentu.
                                  </li>
                              </ul>

                              <h4>8. Tautan ke Website Pihak Ketiga</h4>

                              <p>
                                  LPSE Indonesia dapat menyediakan tautan menuju website resmi LPSE,
                                  portal pengadaan pemerintah, dan website pihak ketiga lainnya.
                              </p>

                              <p>
                                  Ketika pengguna mengakses tautan tersebut, pengguna akan diarahkan
                                  ke website yang berada di luar pengelolaan LPSE Indonesia.
                              </p>

                              <p>
                                  Kami tidak bertanggung jawab atas kebijakan privasi, pengelolaan data,
                                  keamanan, maupun konten yang disediakan oleh website pihak ketiga.
                                  Pengguna disarankan membaca kebijakan privasi masing-masing website
                                  yang dikunjungi.
                              </p>

                              <h4>9. Masa Penyimpanan Informasi</h4>

                              <p>
                                  Informasi pengguna disimpan selama diperlukan untuk memenuhi tujuan
                                  pengumpulan, penyediaan layanan, pemenuhan kewajiban hukum, dan
                                  kepentingan keamanan sistem.
                              </p>

                              <p>
                                  Informasi teknis seperti log aktivitas dapat disimpan dalam jangka
                                  waktu tertentu sesuai kebutuhan operasional dan kebijakan retensi
                                  data yang diterapkan oleh pengelola.
                              </p>

                              <p>
                                  Apabila informasi tidak lagi diperlukan, pengelola akan melakukan
                                  penghapusan, pemusnahan, atau anonimisasi sesuai ketentuan yang
                                  berlaku, sepanjang tidak terdapat kewajiban hukum untuk
                                  mempertahankannya.
                              </p>

                              <h4>10. Hak Pengguna atas Data Pribadi</h4>

                              <p>
                                  Sesuai dengan ketentuan peraturan perundang-undangan mengenai
                                  Pelindungan Data Pribadi di Indonesia, pengguna memiliki hak
                                  terkait pemrosesan data pribadi, antara lain:
                              </p>

                              <ul>
                                  <li>Memperoleh informasi mengenai identitas pengelola dan tujuan pemrosesan data pribadi.</li>
                                  <li>Meminta akses dan memperoleh salinan data pribadi sesuai ketentuan yang berlaku.</li>
                                  <li>Memperbarui atau memperbaiki data pribadi yang tidak akurat.</li>
                                  <li>Meminta penghapusan atau pemusnahan data pribadi sesuai ketentuan hukum.</li>
                                  <li>Menarik kembali persetujuan pemrosesan data pribadi apabila pemrosesan didasarkan pada persetujuan.</li>
                                  <li>Mengajukan keberatan terhadap keputusan yang hanya didasarkan pada pemrosesan otomatis apabila memenuhi ketentuan yang berlaku.</li>
                                  <li>Mengajukan pengaduan terkait dugaan pelanggaran pelindungan data pribadi.</li>
                              </ul>

                              <p>
                                  Permintaan terkait data pribadi dapat disampaikan melalui kontak
                                  resmi pengelola LPSE Indonesia. Setiap permintaan akan ditinjau
                                  dan ditindaklanjuti sesuai ketentuan hukum yang berlaku.
                              </p>

                              <h4>11. Privasi Anak</h4>

                              <p>
                                  Layanan LPSE Indonesia tidak secara khusus ditujukan kepada anak-anak.
                                  Kami tidak secara sengaja meminta atau mengumpulkan data pribadi
                                  anak tanpa dasar pemrosesan dan persyaratan yang sesuai dengan
                                  ketentuan peraturan perundang-undangan.
                              </p>

                              <p>
                                  Apabila diketahui terdapat pengumpulan data pribadi anak yang
                                  dilakukan tanpa memenuhi persyaratan hukum, pengelola akan
                                  melakukan peninjauan dan mengambil tindakan yang diperlukan.
                              </p>

                              <h4>12. Perubahan Kebijakan Privasi</h4>

                              <p>
                                  LPSE Indonesia dapat melakukan perubahan atau pembaruan terhadap
                                  Kebijakan Privasi ini sewaktu-waktu untuk menyesuaikan perkembangan
                                  layanan, teknologi, maupun peraturan perundang-undangan.
                              </p>

                              <p>
                                  Setiap perubahan akan dipublikasikan melalui halaman ini dengan
                                  mencantumkan tanggal pembaruan terakhir. Pengguna disarankan
                                  untuk memeriksa halaman Kebijakan Privasi secara berkala.
                              </p>

                              <h4>13. Dasar Hukum</h4>

                              <p>
                                  Pengelolaan informasi dan data pribadi pada LPSE Indonesia
                                  memperhatikan ketentuan peraturan perundang-undangan yang berlaku
                                  di Republik Indonesia, antara lain:
                              </p>

                              <ul>
                                  <li>
                                      Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.
                                  </li>
                                  <li>
                                      Undang-Undang Nomor 11 Tahun 2008 tentang Informasi dan Transaksi
                                      Elektronik beserta perubahannya.
                                  </li>
                                  <li>
                                      Peraturan Pemerintah Nomor 71 Tahun 2019 tentang Penyelenggaraan
                                      Sistem dan Transaksi Elektronik.
                                  </li>
                                  <li>
                                      Peraturan perundang-undangan lain yang relevan dengan
                                      penyelenggaraan sistem elektronik dan pelindungan data pribadi.
                                  </li>
                              </ul>

                              <h4>14. Hubungi Kami</h4>

                              <p>
                                  Apabila Anda memiliki pertanyaan, permintaan informasi, keberatan,
                                  atau pengaduan terkait Kebijakan Privasi dan pengelolaan data
                                  pribadi pada LPSE Indonesia, silakan menghubungi kami melalui:
                              </p>

                              <ul>
                                  <li><strong>Nama Platform:</strong> LPSE Indonesia</li>
                                  <li><strong>Website:</strong> https://lpse.geolandmap.co.id</li>
                                  <li><strong>Email:</strong> admin@gmail.com</li>
                              </ul>

                              <p>
                                  Kami berkomitmen untuk terus meningkatkan kualitas layanan,
                                  menjaga keamanan informasi, serta menghormati hak privasi
                                  seluruh pengguna LPSE Indonesia.
                              </p>

                              <hr>

                              <p class="text-center">
                                  <strong>© 2026 LPSE Indonesia. All Rights Reserved.</strong>
                              </p>

                          </div>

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