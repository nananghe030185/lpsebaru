<!-- Page Sidebar Start-->
<div class="sidebar-wrapper" data-sidebar-layout="stroke-svg">
    <div>
        <div class="logo-wrapper">
            <a href="{{ route('admin.dashboard') }}">
                <img class="img-fluid for-light" src="{{ asset('assets/images/logo/logo-icon.png') }}" alt="" width="31px">
                <img class="img-fluid for-dark" src="{{ asset('assets/images/logo/logo-icon.png') }}" alt="" width="31px">
            </a>
            <div class="back-btn">
                <i class="fa-solid fa-angle-left"></i>
            </div>
            <div class="toggle-sidebar">
                <i class="status_toggle middle sidebar-toggle" data-feather="grid"></i>
            </div>
        </div>
        <div class="logo-icon-wrapper">
            <a href="{{ route('admin.dashboard') }}">
                <img class="img-fluid" src="{{ asset('assets/images/logo/logo-icon.png') }}" alt="admin1" width="31px">
            </a>
        </div>
        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn">
                        <a href="{{ route('admin.dashboard') }}">
                            <img class="img-fluid" src="{{ asset('assets/images/logo/logo-icon.png') }}" alt="admin2">
                        </a>
                        <div class="mobile-back text-end">
                            <span>Back</span><i class="fa-solid fa-angle-right ps-2" aria-hidden="true"></i>
                        </div>
                    </li>
                    <li class="pin-title sidebar-main-title">
                        <div>
                            <h6>{{ __('Pinned') }}</h6>
                        </div>
                    </li>
                    <li class="sidebar-main-title">
                        <div>
                            <h6>{{ __('General') }}</h6>
                        </div>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.dashboard') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-home') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.dashboard') }}</span>
                        </a>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <label class="badge badge-light-primary">{{ App\Models\Invoice::count() }}</label>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.invoice.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-task') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-task') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.invoice') }} </span>
                        </a>
                    </li>
                    
                    <li class="sidebar-main-title">
                        <div>
                            <h6>{{ __('sidebar.master-data') }}</h6>
                        </div>
                    </li>

                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.lpse.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-board') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-board') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.lpse') }} </span>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.satuan-kerja.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-board') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-board') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.satuankerja') }} </span>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.klpdi.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-board') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-board') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.klpdi') }} </span>
                        </a>
                    </li>

                    <li class="sidebar-main-title">
                        <div>
                            <h6>{{ __('sidebar.paket') }}</h6>
                        </div>
                    </li>

                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.lelang-sirup.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-widget') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-widget') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.lelangsirup') }} </span>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.tender-lpse.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-widget') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-widget') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.lelanglpse') }} </span>
                        </a>
                    </li>

                    <li class="sidebar-main-title">
                        <div>
                            <h6>{{ __('Analisa Penyedia') }}</h6>
                        </div>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.penyedia.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-user') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-user') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.penyedia') }} </span>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.analisa-penyedia.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-learning') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-learning') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.analisa-penyedia') }} </span>
                        </a>
                    </li>
                    
                    <li class="sidebar-main-title">
                        <div>
                            <h6>{{ __('sidebar.administrator') }}</h6>
                        </div>
                    </li>

                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-blog') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-blog') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.blog') }} </span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li>
                                <a href="{{ route('admin.category.index')}}">
                                    {{ __('sidebar.category') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.blog.index')}}">
                                    {{ __('sidebar.article') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.tag.index')}}">
                                    {{ __('sidebar.tag') }}
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-chat') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-chat') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.broadcast') }} </span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li>
                                <a href="{{ route('admin.broadcast.email')}}">{{ __('sidebar.email') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.broadcast.whatsapp')}}">{{ __('sidebar.whatsapp') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.broadcast.telegram')}}">{{ __('sidebar.telegram') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.broadcast.notification')}}">{{ __('sidebar.notification') }}</a>
                            </li>
                        </ul>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-user') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-user') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.user') }} </span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li><a href="{{ route('admin.user.group.index')}}">{{ __('sidebar.usergroup') }}</a></li>
                            {{-- <li><a href="{{ route('admin.user.profile')}}">{{ __('User Profile') }}</a></li> --}}
                            <li><a href="{{ route('admin.user.index')}}">{{ __('sidebar.user') }}</a></li>
                            <li><a href="{{ route('admin.role.index')}}">{{ __('sidebar.role') }}</a></li>
                        </ul>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-icons') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-icons') }}"></use>
                            </svg>
                            <span>{{ __('Pengaturan') }} </span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li><a href="{{ route('admin.applikasi.index')}}">{{ __('sidebar.application') }}</a></li>
                            <li><a href="{{ route('admin.whatsapp.index')}}">{{ __('sidebar.whatsapp') }}</a></li>
                            <li><a href="{{ route('admin.pengaturan.hapus-data')}}">{{ __('sidebar.removedata') }}</a></li>
                            <li><a href="{{ route('admin.auto-respon.index')}}">{{ __('sidebar.autoresponse') }}</a></li>
                            <li><a href="{{ route('admin.pengaturan.artisan')}}">{{ __('sidebar.artisan') }}</a></li>
                        </ul>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-report') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-report') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.report') }} </span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li><a href="{{ route('admin.laporan.komisi.index')}}">{{ __('sidebar.commision') }}</a></li>
                            <li><a href="{{ route('admin.laporan.keuangan')}}">{{ __('sidebar.finance') }}</a></li>
                        </ul>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#inbox') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-inbox') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.inout') }} </span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li><a href="{{ route('admin.inout.inbox.index')}}">{{ __('sidebar.inbox') }}</a></li>
                            <li><a href="{{ route('admin.inout.outbox.index')}}">{{ __('sidebar.outbox') }}</a></li>
                        </ul>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.kupon.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-board') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-board') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.coupon') }} </span>
                        </a>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.pengumuman.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-board') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-board') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.announcement') }} </span>
                        </a>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('admin.errorlog.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-board') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-board') }}"></use>
                            </svg>
                            <span>{{ __('sidebar.errorlog') }} </span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </nav>
    </div>
</div>
<!-- Page Sidebar Ends-->
