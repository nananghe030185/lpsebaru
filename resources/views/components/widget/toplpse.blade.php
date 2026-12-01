@props(['href' => '#','datas' => []])
<div class="card">
    <div class="card-header card-no-border">
        <div class="header-top">
            <h5>Top LPSE</h5>
            <div class="card-header-right-icon">
                <div class="dropdown icon-dropdown">
                    <button class="btn dropdown-toggle" id="recentButton" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="icon-more-alt"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="recentButton">
                        <a class="dropdown-item" href="{{ $href }}">Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body px-0 pt-0 common-option">
        <div class="recent-table table-responsive currency-table recent-order-table custom-scrollbar">
            <table class="table" id="main-recent-order">
                <thead>
                    <tr>
                        <th></th>
                        <th>Nama LPSE</th>
                        <th>Total Paket</th>
                        <th>Total Pagu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $lpse)
                        <tr>
                            <td></td>
                            <td>
                                {{ $media = $lpse->getFirstMedia('logo'); }}
                                @if($media)
                                    <div class="d-inline-flex gap-1">
                                        <img src="{{ $media->getUrl() }}"  class="img-thumbnail img-fix img-fluid rounded" width="40px">
                                        {{-- <div class="text-ellipsis w-96 text-nowrap">
                                            {{ $lpse->nama_lpse }}
                                        </div> --}}
                                        <div> 
                                            <a class="f-14 mb-0 f-w-500 c-light" href="{{$lpse->link}}">{{$lpse->nama_lpse}}</a>
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td>{{number_format($lpse->jumlah_paket)}}</td>
                            <td>{{App\Helpers\TableHelper::nominal_simple($lpse->jumlah_pagu)}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>