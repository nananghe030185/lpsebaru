@extends('layouts.admin.master')

@section('title', 'Tambah Data')

@section('css')
    {{-- <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}"> --}}
@endsection

@section('main_content')
    <!-- Bradcrumb -->
    <x-breadcrumb parent="penyedia" route="{{ route('admin.penyedia.index') }}">Create</x-breadcrumb>

    {{-- Form --}}
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                 <form class="row g-3 custom-input" id="userForm" action="{{ route('admin.penyedia.store') }}" method="POST">
                <div class="card">
                    <div class="card-header">
                        <h4>Tambah penyedia</h4>
                    </div>
                    <div class="card-body">
                            @csrf
                            @method('POST')
                            @include('admin.penyedia.form')
                    </div>
                    <div class="card-footer text-end d-inline-flex gap-1 justify-content-end">
                         <x-form.buttonsimpan></x-form.buttonsimpan>
                        <x-form.buttonbatal :href="route('admin.penyedia.index')"></x-form.buttonbatal>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- <script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/flat-pickr/flatpickr.js') }}"></script>
    <script src="{{ asset('assets/js/flat-pickr/custom-flatpickr.js') }}"></script> --}}
@endsection