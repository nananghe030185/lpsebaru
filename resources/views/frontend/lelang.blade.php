@extends('frontend.layouts.master')

@section('description', $description)
@section('title', $title)

@section('css')
@endsection

@section('jumbotron')
@endsection

@section('main')
    <section class="section-frame overflow-hidden">
        <div class="wrapper bg-repeat bg-fixed bg-image text-white" data-image-src="./assets/images/pattern.png">
          <div class="container py-14 xl:!py-24 lg:!py-24 md:!py-24 !text-center">
            <div class="flex flex-wrap mx-[-15px]">
              <div class="md:w-7/12 lg:w-6/12 xl:w-5/12 w-full flex-[0_0_auto] px-[15px] max-w-full !mx-auto">
                <h1 class="text-[calc(1.365rem_+_1.38vw)] font-bold leading-[1.2] xl:text-[2.4rem] !mb-3 text-white">{{ $title }}</h1>
                <p class="lead lg:!px-[1.25rem] xl:!px-[1.25rem] xxl:!px-[2rem] leading-[1.65] text-[0.9rem] font-medium !mb-[.25rem]">{{ $description }}</p>
              </div>
              <!-- /column -->
            </div>
            <!-- /.row -->
          </div>
          <!-- /.container -->
        </div>
        <!-- /.wrapper -->
      </section>
      <!-- /section -->
      <div class="wrapper !bg-[#ffffff]">
        <div class="container py-[4.5rem] xl:!py-24 lg:!py-24 md:!py-24">
          <div class="flex flex-wrap mx-[-15px] xl:mx-[-35px] lg:mx-[-20px]">
            <div class="xl:w-8/12 lg:w-8/12 w-full flex-[0_0_auto] px-[15px] max-w-full md:px-[20px] lg:px-[20px] xl:px-[35px]">
              <div class="blog classic-view">
                @foreach ($lelangs as $lelang)
                <article class="post mb-8" data-cue="fadeIn">
                    <div class="card">
                      <div class="card-body flex-[1_1_auto] p-[40px] xl:p-[2rem_2.5rem_1.25rem] lg:p-[2rem_2.5rem_1.25rem] md:p-[2rem_2.5rem_1.25rem] sm:pb-4 xsm:pb-4  ">
                        <div class="post-header !mb-[.9rem]">
                          <!-- /.post-category -->
                          <h2 class="post-title mt-1 !leading-[1.35] !mb-0"><a class="text-[#343f52] hover:text-[#45c4a0]" href="/lelang/{{$lelang->slug}}">{{ $lelang->nama_paket }}</a></h2>
                        </div>
                        <!-- /.post-header -->
                        <div class="!relative">
                          <p>
                            <table class="table table-striped">
                               <tr>
                                    <td>Kode RUP</td>
                                    <td>{{ $lelang->kode_rup}}</td>
                               </tr>
                               <tr>
                                    <td>Satuan Kerja</td>
                                    <td>{{ $lelang->satuan_kerja}}</td>
                               </tr>
                               <tr>
                                    <td>Nilai Pagu</td>
                                    <td>Rp. {{ number_format($lelang->pagu)}}</td>
                               </tr>
                               <tr>
                                    <td>Sumber Dana</td>
                                    <td>{{ $lelang->sumber_dana }}</td>
                               </tr>
                               <tr>
                                    <td>Jenis Pengadaan</td>
                                    <td>{{ $lelang->jenis_pengadaan}}</td>
                               </tr>
                               <tr>
                                    <td>Metode Pemilihan</td>
                                    <td>{{ $lelang->pemilihan}}</td>
                               </tr>
                               
                            </table>
                          </p>
                        </div>
                        <!-- /.post-content -->
                      </div>
                      <!--/.card-body -->
                      <div class="card-footer xl:p-[1.25rem_2.5rem_1.25rem] lg:p-[1.25rem_2.5rem_1.25rem] md:p-[1.25rem_2.5rem_1.25rem] p-[18px_40px]">
                        <ul class="text-[0.7rem] text-[#aab0bc] m-0 p-0 list-none flex  !mb-0">
                            <li class="post-likes !ml-auto inline-block">
                                <a class="text-[#aab0bc] hover:text-[#3f78e0] hover:border-[#3f78e0]" href="/r/lelang/{{ $lelang->slug }}">
                                    <i class="uil uil-heart-alt pr-[0.2rem] align-[-.05rem] before:content-['\eb60']"></i>
                                    Lelang Detail
                                </a>
                            </li>
                        </ul>
                        <!-- /.post-meta -->
                      </div>
                      <!-- /.card-footer -->
                    </div>
                    <!-- /.card -->
                  </article>
                @endforeach
              </div>
              <a href="{{ route('register') }}" class="btn btn-expand btn-soft-green !rounded-[50rem] mr-5 mb-5"><i class="uil uil-arrow-right before:content-['\e94c']"></i><span>Lelang Lainnya</span></a>
            </div>
            <!-- /column -->
            @include('frontend.layouts.sidebar')
            <!-- /column .sidebar -->
          </div>
          <!-- /.row -->
        </div>
        <!-- /.container -->
      </div>
@endsection

@section('script')
@endsection