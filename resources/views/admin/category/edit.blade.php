@extends('layouts.admin.master')

@section('title', 'Edit Category')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/nestable-style.css') }}">
@endsection

@section('main_content')
<x-breadcrumb parent="Category" route="{{ route('admin.category.index') }}">Edit Kategori</x-breadcrumb>

<div class="container-fluid">
    <div class="row">
        <div class="col-xxl-5 col-lg-6">
            <div class="card height-equal">
                <div class="card-header categories-edit">
                    <h4>Categories</h4>
                    <a href="{{ route('admin.category.index') }}" class="btn btn-primary">{{ __('Add Category') }}</a>
                </div>
                <div class="card-body">
                    @include('admin.category.list', ['category' => $category])
                </div>
            </div>
        </div>
        <div class="col-xxl-7 col-lg-6">
          <form class="row g-3 custom-input theme-form" id="categoryForm" action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
              <div class="card height-equal">
                  <div class="card-header">
                      <h4>Edit Category</h4>
                  </div>
                  <div class="card-body">
                    @include('admin.category.fields', ['parents' => $category->parent])
                  </div>
                  <div class="card-footer text-end d-inline-flex gap-1 justify-content-end">
                      <x-form.buttonsimpan></x-form.buttonsimpan>
                      <x-form.buttonbatal href="{{ route('admin.category.index')}}"></x-form.buttonbatal>
                  </div>
              </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('assets/js/nestable/jquery.nestable.min.js')}}"></script> 
<script src="{{ asset('assets/js/bookmark/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/js/custom-validation/validation.js') }}"></script>
<script>
  $(document).ready(function() {
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    function updateToDatabase() {
      idString = $('.dd').nestable('toArray', {
        attribute: 'data-id'
      });
      var orderIndex = [];
      $('#nestable3 li').each(function(index) {
        orderIndex.push({
          id: $(this).attr('data-id'),
          order: index
        })
      });
      var mergedArray = Object.values(Object.groupBy([...orderIndex, ...idString],
        ({
          id
        }) => id)).map(e => e.reduce((acc, cur) => ({
        ...acc,
        ...cur
      })));

      $.ajax({
        url: '{{ route("admin.category.update.orders") }}',
        method: 'POST',
        data: {
          categories: mergedArray
        },
        success: function() {
          //
        }
      })
    }

    $('.dd').nestable({
      maxDepth: 12
    }).on('change', updateToDatabase);
  })
</script>
@endsection