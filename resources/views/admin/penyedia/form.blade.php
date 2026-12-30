@php
    $now = \Carbon\Carbon::now();
@endphp
<div class="container-fluid">
    <div class="form theme-form">
        <div class="row">
            <div class="col-lg-6">
                <div class="mt-3">
                    <x-form.text name="nama_perusahaan" :value="$penyedium->nama_perusahaan ?? ''">{{ __('Nama Perusahaan') }}</x-form.text>
                </div>
                <div class="mt-3">
                    <x-form.textarea name="alamat" :value="$penyedium->alamat ?? ''">Alamat</x-form.textarea>
                </div>
                <div class="mt-3">
                    <x-form.text name="npwp" :value="$penyedium->npwp ?? ''">{{ __('NPWP') }}</x-form.text>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mt-3">
                    <x-form.text name="website" :value="$penyedium->website ?? ''">{{ __('Website') }}</x-form.text>
                </div>
                <div class="mt-3">
                    <x-form.text name="email" :value="$penyedium->email ?? ''">{{ __('Email') }}</x-form.text>
                </div>
                <div class="mt-3">
                    <x-form.text name="telepon" :value="$penyedium->telepon ?? ''">{{ __('Telepon') }}</x-form.text>
                </div>
                <div class="mt-3">
                    <x-form.text name="handphone" :value="$penyedium->handphone ?? ''">{{ __('Handphone') }}</x-form.text>
                </div>
                <div class="mt-3">
                    <x-form.text name="jumlah_pekerjaan" :value="$penyedium->jumlah_pekerjaan ?? ''" type="number">{{ __('Jumlah Pekerjaan') }}</x-form.text>
                </div>
            </div>
        </div>
    </div>
</div>