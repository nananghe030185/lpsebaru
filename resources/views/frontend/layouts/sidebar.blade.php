<aside class="xl:w-4/12 lg:w-4/12 w-full flex-[0_0_auto] xl:px-[35px] lg:px-[20px] px-[15px] max-w-full sidebar mt-8 xl:!mt-6 lg:!mt-6">
    <div class="widget">
        <form class="search-form relative before:content-['\eca5'] before:block before:absolute before:-translate-y-2/4 before:text-[0.9rem] before:text-[#959ca9] before:z-[9] before:right-3 before:top-2/4 font-Unicons">
        <div class="form-floating relative !mb-0">
            <input id="search-form" type="text" class="form-control relative block w-full text-[.75rem] font-medium text-[#60697b] bg-[#fefefe] bg-clip-padding border shadow-[0_0_1.25rem_rgba(30,34,40,0.04)] rounded-[0.4rem] border-solid border-[rgba(8,60,130,0.07)] transition-[border-color] duration-[0.15s] ease-in-out focus:text-[#60697b] focus:bg-[rgba(255,255,255,.03)] focus:shadow-[0_0_1.25rem_rgba(30,34,40,0.04),unset] focus:!border-[rgba(63,120,224,0.5)] focus-visible:!border-[rgba(63,120,224,0.5)] focus-visible:!outline-0 placeholder:text-[#959ca9] placeholder:opacity-100 m-0 !pr-9 p-[.6rem_1rem] h-[calc(2.5rem_+_2px)] min-h-[calc(2.5rem_+_2px)] leading-[1.25]" placeholder="Search">
            <label for="search-form" class="inline-block text-[#959ca9] text-[.75rem] absolute z-[2] h-full overflow-hidden text-start text-ellipsis whitespace-nowrap pointer-events-none border origin-[0_0] px-4 py-[0.6rem] border-solid border-transparent left-0 top-0 font-Manrope
            ">Search</label>
        </div>
        </form> 
    </div>
    <!-- /.widget -->
    <div class="widget mt-[40px]">
        <h4 class="widget-title !mb-3">Tentang Kami</h4>
        <p>Kami adalah platform digital yang dikembangkan untuk mengumpulkan, mengintegrasikan, dan menyajikan informasi tender dan pengadaan barang/jasa pemerintah dari berbagai LPSE (Layanan Pengadaan Secara Elektronik) di seluruh Indonesia ke dalam satu basis data terpadu. Kami hadir untuk memudahkan pengguna dalam mencari, memantau, dan memperoleh informasi tender secara lebih cepat, praktis, dan efisien melalui satu pintu akses. Dengan memanfaatkan teknologi informasi, kami berkomitmen menyediakan informasi yang terstruktur, mudah diakses, dan terus diperbarui guna mendukung transparansi serta memperluas akses informasi pengadaan bagi masyarakat, penyedia barang/jasa, dan para pelaku usaha di Indonesia.</p>
        <nav class="nav social">
            <a class=" text-[1rem] transition-all duration-[0.2s] ease-in-out translate-y-0 motion-reduce:transition-none hover:translate-y-[-0.15rem] m-[0_.7rem_0_0]" href="#"><i class=" text-[1rem] text-[#5daed5] before:content-['\ed59'] uil uil-twitter"></i></a>
            <a class=" text-[1rem] transition-all duration-[0.2s] ease-in-out translate-y-0 motion-reduce:transition-none hover:translate-y-[-0.15rem] m-[0_.7rem_0_0]" href="#"><i class=" text-[1rem] text-[#4470cf] before:content-['\eae2'] uil uil-facebook-f"></i></a>
            <a class=" text-[1rem] transition-all duration-[0.2s] ease-in-out translate-y-0 motion-reduce:transition-none hover:translate-y-[-0.15rem] m-[0_.7rem_0_0]" href="#"><i class=" text-[1rem] text-[#e94d88] before:content-['\eaa2'] uil uil-dribbble"></i></a>
            <a class=" text-[1rem] transition-all duration-[0.2s] ease-in-out translate-y-0 motion-reduce:transition-none hover:translate-y-[-0.15rem] m-[0_.7rem_0_0]" href="#"><i class=" text-[1rem] text-[#d53581] before:content-['\eb9c'] uil uil-instagram"></i></a>
            <a class=" text-[1rem] transition-all duration-[0.2s] ease-in-out translate-y-0 motion-reduce:transition-none hover:translate-y-[-0.15rem] m-[0_.7rem_0_0]" href="#"><i class=" text-[1rem] text-[#c8312b] before:content-['\edb5'] uil uil-youtube"></i></a>
        </nav>
        <!-- /.social -->
    </div>
    <!-- /.widget -->
    <div class="widget mt-[40px]">
        <h4 class="widget-title !mb-3">Popular Posts</h4>
        <ul class="m-0 p-0 after:content-[''] after:block after:h-0 after:clear-both after:invisible">
            @foreach($popularpost as $post)
            @php
                $postmedia = $post->getFirstMedia('thumbnail')
            @endphp
            <li class=" clear-both block overflow-hidden">

                @if($postmedia)
                    <figure class="!rounded-[.4rem] float-left w-14 !h-[4.5rem]">
                        <a href="{{ route('frontend.blog.detail', $post->id) }}">
                            <img class="!rounded-[.4rem]" src="{{ $postmedia->getUrl() }}" alt="image">
                        </a>
                    </figure>
                @endif
                <div class="!relative ml-[4.25rem] mb-0">
                    <h6 class="!mb-2"> 
                        <a class="text-[#343f52] hover:text-[#3f78e0]" href="{{ route('frontend.blog.detail', $post->slug) }}">{{ $post->title }}</a> 
                    </h6>
                    <ul class="text-[0.7rem] text-[#aab0bc] m-0 p-0 list-none">
                        <li class="post-date inline-block"><i class="uil uil-calendar-alt pr-[0.2rem] align-[-.05rem] before:content-['\e9ba']"></i>
                            <span>{{ $post->created_at->format('d M Y') }}</span>
                        </li>
                        <li class="post-comments inline-block before:content-[''] before:inline-block before:w-[0.2rem] before:h-[0.2rem] before:opacity-50 before:m-[0_.6rem_0] before:rounded-[100%] before:align-[.15rem] before:bg-[#aab0bc]">
                            <a class="text-[#aab0bc] hover:text-[#3f78e0] hover:border-[#3f78e0]" href="#">
                                <i class="uil uil-comment pr-[0.2rem] align-[-.05rem] before:content-['\ea54']"></i>
                                3
                            </a>
                        </li>
                    </ul>
                <!-- /.post-meta -->
                </div>
            </li>
            @endforeach

        </ul>
        <!-- /.image-list -->
    </div>
    <!-- /.widget -->
    <div class="widget mt-[40px]">
        <h4 class="widget-title !mb-3">Categories</h4>
        <ul class="pl-0 list-none bullet-primary !text-inherit">
            @foreach($categories as $category)
            <li class="relative pl-[1rem] before:absolute  before:top-[-0.15rem] before:text-[1rem] before:content-['\2022'] before:left-0 before:font-SansSerif"><a class="text-inherit hover:text-[#3f78e0]" href="#">{{ $category->name }} ({{ $category->post_count }})</a></li>
            @endforeach
        </ul>
    </div>
   

</aside>

