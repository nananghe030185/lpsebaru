@extends('layouts.admin.master')

@section('title', 'Broadcast')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/quill.snow.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.2.0/dist/css/select2.min.css" rel="stylesheet"/> --}}
    
@endsection

@section('main_content')
    <x-breadcrumb :admin="true" parent="Broadcast Notification" route="{{ route('admin.broadcast.notification') }}">Siaran Pesan Notification</x-breadcrumb>

    <div class="container-fluid">
        <div class="email-wrap email-main-wrapper">
            <div class="row">
                <div class="col-xxl-3 col-xl-4 box-col-12">
                    <div class="md-sidebar"> <a class="btn btn-primary md-sidebar-toggle" href="#!">Group User Filter</a>
                        <div class="md-sidebar-aside job-left-aside custom-scrollbar">
                            <div class="email-left-aside">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="email-app-sidebar">
                                            <ul class="nav nav-pills main-menu email-category" id="email-pills-tab" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" id="single-pill-tab" data-bs-toggle="pill" href="#single-pill" role="tab" aria-controls="single-pill" aria-selected="false">
                                                        <i class="fa-solid fa-user"></i>
                                                        <div>Single User</div>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="inbox-pill-tab" data-bs-toggle="pill" href="#inbox-pill" role="tab" aria-controls="inbox-pill" aria-selected="false">
                                                        <i class="fa-solid fa-user-group"></i>
                                                        <div>
                                                            Member<span class="badge badge-light-primary">{{ $member }}</span>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="sent-pill-tab" data-bs-toggle="pill" href="#sent-pill" role="tab" aria-controls="sent-pill" aria-selected="false">
                                                        <i class="fa-solid fa-user-group"></i>
                                                        <div>
                                                            Non Member<span class="badge badge-light-primary">{{ $nonmember }}</span>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" id="starred-pill-tab" data-bs-toggle="pill" href="#starred-pill" role="tab" aria-controls="starred-pill" aria-selected="false">
                                                        <i class="fa-solid fa-user-group"></i>
                                                        <div>
                                                            Semua Pengguna<span class="badge badge-light-primary">{{ $semua }}</span>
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
                                <div class="tab-pane fade show active" id="single-pill" role="tabpanel"
                                    aria-labelledby="single-pill-tab">
                                    <div class="mail-body-wrapper">
                                        <form action="{{ route('admin.broadcast.notification.single') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="card">
                                                <div class="card-body">
                                                    <x-form.select name="user_id" :options="$users->pluck('name', 'id')" :required="true" :selected="old('user_id')">
                                                            Tujuan
                                                    </x-form.select>
                                                    <label>"Parameter yang bisa digunakan {name}, {masaberlaku}"</label>
                                                    <x-form.texteditor name="message" :value="old('message')" toolbar="toolbarsingle" editor="single" :size="false" :sub="false" :super="false" :h1="false" :h2="false" :list="false" :bullet="false" :indentmin1="false" :indentplus1="false" :color="false" :background="false"  :alignleft="false" :aligncenter="false" :alignright="false" :alignjustify="false" :code="false" :image="false" :video="false">Pesan</x-form.texteditor>
                                                    <label>Attachment</label>
                                                    <input class="form-control" type="file" name="image">
                                                </div>
                                                <div class="card-footer text-end d-inline-flex gap-1 justify-content-end">
                                                    <x-form.buttonsimpan icon="fa fa-paper-plane">Kirim</x-form.buttonsimpan>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade show" id="inbox-pill" role="tabpanel"
                                    aria-labelledby="inbox-pill-tab">
                                    <div class="mail-body-wrapper">
                                        <form action="{{ route('admin.broadcast.notification.member') }}" method="POST">
                                            @csrf
                                            <div class="card">
                                                <div class="card-body">
                                                    <label>"Parameter yang bisa digunakan {name}, {masaberlaku}"</label>
                                                    <x-form.texteditor name="message" :value="old('message')" toolbar="toolbarmember" editor="member" :size="false" :sub="false" :super="false"  :h1="false" :h2="false" :list="false" :bullet="false" :indentmin1="false" :indentplus1="false" :color="false" :background="false" :alignleft="false" :aligncenter="false" :alignright="false" :alignjustify="false" :code="false" :image="false" :video="false">Pesan</x-form.texteditor>
                                                    <label>Attachment</label>
                                                    <input class="form-control" type="file" name="image">
                                                </div>
                                                <div class="card-footer text-end d-inline-flex gap-1 justify-content-end">
                                                    <x-form.buttonsimpan icon="fa fa-paper-plane">Kirim</x-form.buttonsimpan>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="sent-pill" role="tabpanel"
                                    aria-labelledby="sent-pill-tab">
                                    <div class="mail-body-wrapper">
                                       <form action="{{ route('admin.broadcast.notification.nonmember') }}" method="POST">
                                            @csrf
                                            <div class="card">
                                                <div class="card-body">
                                                    <label>"Parameter yang bisa digunakan {name}, {masaberlaku}"</label>
                                                    
                                                    <x-form.texteditor name="message" :value="old('message')" toolbar="toolbarnonmember" editor="nonmember" :size="false" :sub="false" :super="false" :h1="false" :h2="false" :list="false" :bullet="false" :indentmin1="false" :indentplus1="false" :color="false" :background="false" :alignleft="false" :aligncenter="false" :alignright="false" :alignjustify="false" :code="false" :image="false" :video="false">Pesan</x-form.texteditor>
                                                    <label>Attachment</label>
                                                    <input class="form-control" type="file" name="image">
                                                </div>
                                                <div class="card-footer text-end d-inline-flex gap-1 justify-content-end">
                                                    <x-form.buttonsimpan icon="fa fa-paper-plane">Kirim</x-form.buttonsimpan>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="starred-pill" role="tabpanel"
                                    aria-labelledby="starred-pill-tab">
                                    <div class="mail-body-wrapper">
                                        <form action="{{ route('admin.broadcast.notification.semua') }}" method="POST">
                                            @csrf
                                            <div class="card">
                                                <div class="card-body">
                                                    <label>"Parameter yang bisa digunakan {name}, {masaberlaku}"</label>
                                                    <x-form.texteditor name="message" :value="old('message')" toolbar="toolbarsemua" editor="semua" :size="false" :sub="false" :super="false"  :h1="false" :h2="false" :list="false" :bullet="false" :indentmin1="false" :indentplus1="false" :color="false" :background="false" :alignleft="false" :aligncenter="false" :alignright="false" :alignjustify="false" :code="false" :image="false" :video="false">Pesan</x-form.texteditor>
                                                    <label>Attachment</label>
                                                    <input class="form-control" type="file" name="image">
                                                </div>
                                                <div class="card-footer text-end d-inline-flex gap-1 justify-content-end">
                                                    <x-form.buttonsimpan icon="fa fa-paper-plane">Kirim</x-form.buttonsimpan>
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

    <div class="modal fade" id="compose_mail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title fs-5">Kirim Pesan</h4>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body compose-modal">
                    <form>
                        <div class="row mb-lg-3 g-1 mb-2">
                            <label class="col-lg-2 col-form-label" for="composeTo">Tujuan :</label>
                            <div class="col-lg-10">
                                <select name="user_id" id="user_id" class="select21 form-control">
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->email }}</option>
                                    @endforeach
                                </select>
                                {{-- <input class="form-control" id="composeTo" type="email"> --}}
                            </div>
                        </div>
                        <label>"Parameter yang bisa digunakan {name}, {masaberlaku}"</label>
                        <x-form.texteditor name="message" :value="old('message')" toolbar="toolbarsingle" editor="single" :size="false" :sub="false" :super="false" :strike="false" :h1="false" :h2="false" :list="false" :bullet="false" :indentmin1="false" :indentplus1="false" :color="false" :background="false" :blockquote="false" :code="false" :alignleft="false" :aligncenter="false" :alignright="false" :alignjustify="false">Pesan</x-form.texteditor>
                        <div class="row mb-3 align-items-center g-1">
                            <label class="col-lg-2 col-form-label" for="composeSubject">Attachments :</label>
                            <div class="col-lg-10">
                                <input class="form-control" id="formFileMultiple" type="file" multiple="">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn button-light-primary" type="button">Save As Draft</button>
                    <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Send</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>

    <script src="{{ asset('assets/js/blockui/custom-blockui1.js') }}"></script>
    <script src="{{ asset('assets/js/blockui/custom-freeze1.js') }}"></script>
    <script src="{{ asset('assets/js/trash.js') }}"></script>
    <script src="{{ asset('assets/js/letter-box/custom-mail-pagination.js') }}"></script>
    <script src="{{ asset('assets/js/letter-box/custom-usermail.js') }}"></script>
    <script src="{{ asset('assets/js/editors/quill.js') }}"></script>
    <script src="{{ asset('assets/js/print.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip-init.js') }}"></script>
    <script src="{{ asset('assets/js/editors/custom-quill.js') }}"></script>
    <script src="{{ asset('assets/js/custom-add-product5.js') }}"></script>

   <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "{{ __('Pilih Pengguna') }}",
                allowClear: true
            });
        });
    </script>
@endsection
