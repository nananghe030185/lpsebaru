@php
    $now = \Carbon\Carbon::now();
@endphp
<div class="container-fluid">
    <div class="form theme-form">
        <div class="row">
            <div class="col-lg-6">
                <x-form.text name="message" :value="isset($pengumuman->message) ? $pengumuman->message : old('message')"  >{{__('Pesan')}}</x-form.text>

                <x-form.calendar name="expire" :value="isset($pengumuman->expire) ? $pengumuman->expire : old('expire')" :required="true">{{__('Masa Kadaluarsa')}}</x-form.calendar>

                <x-form.toggle name="status" :toggle="$pengumuman" :value="old('status', $pengumuman->status)">Status</x-form.toggle>

            </div>
        </div>
    </div>
</div>