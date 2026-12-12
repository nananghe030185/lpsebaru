@extends('layouts.admin.master')

@section('title', 'Broadcast')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/quill.snow.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
@endsection

@section('main_content')
    <x-breadcrumb :admin="true" parent="Broadcast WhatsApp" route="{{ route('admin.broadcast.whatsapp') }}">Siaran Pesan WhatsApp</x-breadcrumb>

    <div class="container-fluid">
        <div class="email-wrap email-main-wrapper">
            <div class="row">
                <div class="col-xxl-3 col-xl-4 box-col-12">
                    <div class="md-sidebar"> 
                        <a class="btn btn-primary md-sidebar-toggle" href="#!">email
                            filter</a>
                        <div class="md-sidebar-aside job-left-aside custom-scrollbar">
                            <div class="email-left-aside">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="email-app-sidebar">
                                            <ul class="nav nav-pills main-menu email-category" id="email-pills-tab"
                                                role="tablist">
                                                <li class="nav-item"><a class="nav-link active" id="inbox-pill-tab"
                                                        data-bs-toggle="pill" href="#inbox-pill" role="tab"
                                                        aria-controls="inbox-pill" aria-selected="false">
                                                        <i class="fa-solid fa-user-group"></i>
                                                        <div>Member<span class="badge badge-light-primary">{{ $member }}</span>
                                                        </div>
                                                    </a></li>
                                                <li class="nav-item"><a class="nav-link" id="sent-pill-tab"
                                                        data-bs-toggle="pill" href="#sent-pill" role="tab"
                                                        aria-controls="sent-pill" aria-selected="false">
                                                        <i class="fa-solid fa-user-group"></i>
                                                        <div>Non Member<span class="badge badge-light-primary">{{ $nonmember }}</span>
                                                        </div>
                                                    </a></li>
                                                <li class="nav-item"><a class="nav-link" id="starred-pill-tab"
                                                        data-bs-toggle="pill" href="#starred-pill" role="tab"
                                                        aria-controls="starred-pill" aria-selected="false">
                                                        <i class="fa-solid fa-user-group"></i>
                                                        <div>Semua Pengguna<span class="badge badge-light-primary">{{ $semua }}</span>
                                                        </div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-9 col-xl-8 box-col-12">
                    <div class="email-right-aside">
                        <div class="card email-body email-list">
                            <div class="tab-content block-wrapper position-relative" id="email-pills-tabContent">
                                <div class="tab-pane fade show active" id="inbox-pill" role="tabpanel"
                                    aria-labelledby="inbox-pill-tab">
                                    <div class="mail-body-wrapper">
                                        <form action="{{ route('admin.broadcast.whatsapp.member') }}" method="POST">
                                            @csrf
                                            <div class="card">
                                                <div class="card-body">
                                                    <x-form.texteditor name="message" :value="old('message')" toolbar="toolbarmember" editor="member">Pesan</x-form.texteditor>
                                                </div>
                                                <div class="card-footer">
                                                    <button type="submit" name="submit" class="btn btn-primary">Kirim</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="sent-pill" role="tabpanel"
                                    aria-labelledby="sent-pill-tab">
                                    <div class="mail-body-wrapper">
                                       <form action="{{ route('admin.broadcast.whatsapp.nonmember') }}" method="POST">
                                            @csrf
                                            <div class="card">
                                                <div class="card-body">
                                                    <x-form.texteditor name="message" :value="old('message')" toolbar="toolbarnonmember" editor="nonmember">Pesan</x-form.texteditor>
                                                </div>
                                                <div class="card-footer">
                                                    <button type="submit" name="submit" class="btn btn-primary">Kirim</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="starred-pill" role="tabpanel"
                                    aria-labelledby="starred-pill-tab">
                                    <div class="mail-body-wrapper">
                                        <form action="{{ route('admin.broadcast.whatsapp.semua') }}" method="POST">
                                            @csrf
                                            <div class="card">
                                                <div class="card-body">
                                                    <x-form.texteditor name="message" :value="old('message')" toolbar="toolbarsemua" editor="semua">Pesan</x-form.texteditor>
                                                </div>
                                                <div class="card-footer">
                                                    <button type="submit" name="submit" class="btn btn-primary">Kirim</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- Container-fluid Ends-->
@endsection

@section('scripts')
    <script src="{{ asset('assets/js/blockui/custom-blockui1.js') }}"></script>
    <script src="{{ asset('assets/js/blockui/custom-freeze1.js') }}"></script>
    <script src="{{ asset('assets/js/trash.js') }}"></script>
    <script src="{{ asset('assets/js/letter-box/custom-mail-pagination.js') }}"></script>
    <script src="{{ asset('assets/js/letter-box/custom-usermail.js') }}"></script>
    <script src="{{ asset('assets/js/editors/quill.js') }}"></script>
    <script src="{{ asset('assets/js/editors/custom-quill.js') }}"></script>
    <script src="{{ asset('assets/js/print.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip-init.js') }}"></script>
    <script src="{{ asset('assets/js/custom-add-product5.js') }}"></script>

   
@endsection
