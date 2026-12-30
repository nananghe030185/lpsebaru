@props(['href' => '#', 'label' => 'Batal'])

<a href="{{ $href }}" class="btn btn-danger"><span class="fa fa-times-circle pe-1"></span>{{ $slot != '' ? $slot : $label }}</a>