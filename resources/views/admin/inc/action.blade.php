<div class="action-div">
    @isset($data)

        @isset($fokusLelang)
            @if($isfokusLelang)
                <i data-feather="star" class="text-warning"></i>
            @else
                <a href="{{ route($fokusLelang, $data) }}" class="star-icon" title="Fokus">
                    <i data-feather="star"></i>
                </a>
            @endif
        @endisset

        @isset($fokusTender)
            @if ($isFokusTender)
                <i data-feather="star" class="text-warning"></i>
            @else
                <a href="{{ route($fokusTender , $data) }}" class="star-icon" title="Fokus">
                    <i data-feather="star"></i>
                </a>
            @endif
            
        @endisset

        @isset($fokusKataKunci)
            @if ($isFokusKataKunci)
                <i data-feather="star" class="text-warning"></i>
            @else
                <a href="{{ route($fokusKataKunci , $data) }}" class="star-icon" title="Fokus">
                    <i data-feather="star"></i>
                </a>
            @endif
        @endisset
        
        @isset($edit)
            @if (isset($data->system_reserve) ? !$data->system_reserve : true)
                <a href="{{ route($edit, $data) }}" class="edit-icon" title="Edit Data">
                    <i data-feather="edit"></i>
                @else
                    <a href="javascript:void(0)" class="lock-icon" title="Data ini di proteksi sistem, tidak dapat di edit">
                        <i data-feather="lock"></i>
                    </a>
            @endif
        @endisset
        

        @isset($scan)
            <a href="{{ route($scan, $data) }}" class="star-icon">
                <i data-feather="eye"></i>
            </a>
        @endisset

        @isset($unfokus)
            <a href="{{ route($unfokus, $data) }}" class="star-icon" title="Unfokus">
                <i data-feather="trash-2"></i>
            </a>
        @endisset

        @isset($pay)
            <a href="{{ route($pay, $data) }}" class="star-icon" title="Checkout">
                <i data-feather="shopping-cart"></i>
            </a>
        @endisset
        @isset($resend)
            <a href="{{ route($resend, $data) }}" class="send" title="Resend">
                <i data-feather="send"></i>
            </a>
        @endisset
        @isset($loginwhatsapp)
            <a href="{{ $loginwhatsapp }}" class="edit-icon" title="Login WhatsApp">
                <i data-feather="log-in"></i>
            </a>
        @endisset
        @isset($logoutwhatsapp)
            @if ($data->status != 'connected')
                <a href="javascript:void(0)" class="lock-icon" title="Logout WhatsApp (Session not connected)">
                    <i data-feather="log-out" class="text-muted"></i>
                </a>
            @else
                <a href="{{ $logoutwhatsapp }}" class="edit-icon" title="Logout WhatsApp">
                    <i data-feather="log-out"></i>
                </a>
            @endif
            
        @endisset
        @isset($sendwhatsapp)
            @if ($data->status != 'connected')
                <a href="javascript:void(0)" class="lock-icon" title="Kirim Pesan WhatsApp (Session not connected)">
                    <i data-feather="send" class="text-muted"></i>
                </a>
            @else
                <a href="{{ $sendwhatsapp }}" class="edit-icon" title="Kirim Pesan WhatsApp">
                    <i data-feather="send"></i>
                </a>
            @endif
            
        @endisset

        @isset($delete)
            @if (isset($data->system_reserve) ? !$data->system_reserve : true)
                <a href="{{ route($delete, $data->id) }}" 
                    data-confirm-delete
                    data-confirm-title="Apakah anda yakin ingin menghapus data ini ?"
                    data-confirm-text="Data yang dihapus tidak bisa di kembalikan"
                    data-confirm-button="Hapus"
                    data-confirm-cancel="Batal"
                    data-confirm-cancel-button-color="#d33">
                    <i data-feather="trash-2" class="remove-icon delete-confirmation text-danger" ></i>
                </a>
            @endif
        @endisset

        @isset($show)
            <a href="{{ route($show, $data) }}" class="edit-icon" title="Show Data">
                <i data-feather="eye"></i>
            </a>
        @endisset
        @isset($download)

                <a href="{{ $download }}" class="edit-icon" title="Download Uraian Singkat Pekerjaan">
                    <i data-feather="download"></i>
                </a>
        @endisset
    @endisset
    @isset($toggle)
        <label class="switch">
            <input data-route="{{ route($route, $toggle->id) }}" data-id="{{ $toggle->id }}"
                class="form-check-input toggle-status" type="checkbox" name="{{ $name }}"
                value="{{ $value }}" {{ $value ? 'checked' : '' }}
                @if ($toggle->system_reserve) disabled @endif>
            <span class="switch-state"></span>
        </label>
    @endisset
</div>
