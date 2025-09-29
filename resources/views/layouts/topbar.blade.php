<header class="topbar sticky-top">
    <div class="with-vertical"><!-- ---------------------------------- -->
        <!-- Start Vertical Layout Header -->
        <!-- ---------------------------------- -->
        <nav class="navbar navbar-expand-lg p-0">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                        <div class="nav-icon-hover-bg rounded-circle ">
                            <iconify-icon icon="solar:list-bold-duotone" class="fs-7 text-dark"></iconify-icon>
                        </div>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav quick-links d-none d-lg-flex">
                <li class="nav-item dropdown-hover d-none d-lg-block">
                    <a class="nav-link">Sistem Pendukung Keputusan Penerima Bantuan</a>
                </li>
            </ul>

            <a class="navbar-toggler nav-icon-hover p-0 border-0" href="javascript:void(0)" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="p-2">
                    <i class="ti ti-dots fs-7"></i>
                </span>
            </a>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="d-flex align-items-center justify-content-between">
                    <a href="javascript:void(0)"
                        class="nav-link d-flex d-lg-none align-items-center justify-content-center" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#mobilenavbar"
                        aria-controls="offcanvasWithBothOptions">
                        <div class="nav-icon-hover-bg rounded-circle ">
                            <i class="nav-link" style="font-family: 'Arial', sans-serif;">SPK</i>
                            {{-- <a class="nav-link">Sistem Pendukung Keputusan Penerima Bantuan</a> --}}
                        </div>
                    </a>
                    <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-center">

                        <li class="nav-item">
                            <a class="nav-link nav-icon-hover moon dark-layout" href="javascript:void(0)"
                                style="display: {{ auth()->user()->theme === 'light' ? 'flex' : 'none' }}">
                                <iconify-icon icon="solar:moon-line-duotone" class="moon fs-7"></iconify-icon>
                            </a>
                            <a class="nav-link nav-icon-hover sun light-layout" href="javascript:void(0)"
                                style="display: {{ auth()->user()->theme === 'dark' ? 'flex' : 'none' }}">
                                <iconify-icon icon="solar:sun-2-line-duotone" class="sun fs-7"></iconify-icon>
                            </a>
                        </li>
                        <!-- Notifikasi -->
                        @php
                            $notifications = auth()->user()->notifications;
                            $unreadCount = auth()->user()->unreadNotifications->count();
                        @endphp

                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative nav-icon-hover" href="javascript:void(0)"
                                id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="nav-icon-hover-bg rounded-circle position-relative">
                                    <iconify-icon icon="solar:bell-bing-line-duotone"
                                        class="fs-7 text-dark"></iconify-icon>
                                    @if ($unreadCount > 0)
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                            style="font-size: 0.7rem;">
                                            {{ $unreadCount }}
                                            <span class="visually-hidden">unread notifications</span>
                                        </span>
                                    @endif
                                </div>
                            </a>

                            <!-- Versi yang lebih sederhana dengan tombol text link -->
                            <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up shadow"
                                aria-labelledby="drop2" style="min-width: 350px; max-width: 400px;">

                                <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                                    <h5 class="mb-0 fs-5 fw-semibold">Pemberitahuan</h5>
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($unreadCount > 0)
                                            <span class="badge bg-warning text-dark">{{ $unreadCount }} Baru</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Tombol tandai semua di bagian atas list -->
                                @if ($unreadCount > 0)
                                    <div class="px-4 py-2 bg-light border-bottom d-flex justify-content-end">
                                        <form action="{{ route('notifikasi.baca-semua') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-link p-0 text-primary text-decoration-none fs-2 d-flex align-items-center">
                                                <iconify-icon icon="solar:check-read-line-duotone"
                                                    class="me-1"></iconify-icon>
                                                Tandai semua sebagai dibaca
                                            </button>
                                        </form>
                                    </div>
                                @endif

                                <div class="message-body" data-simplebar style="overflow-x: hidden; max-height: 400px;">
                                    @forelse ($notifications as $notif)
                                        <a href="{{ route('notifikasi.baca', $notif->id) }}"
                                            class="dropdown-item d-flex align-items-start gap-3 px-3 py-1 border-bottom {{ is_null($notif->read_at) ? 'bg-light' : '' }}"
                                            style="transition: background 0.2s;">
                                            <span class="flex-shrink-0 d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px; background: #e9ecef; border-radius: 50%;">
                                                <iconify-icon
                                                    icon="{{ $notif->data['icon'] ?? 'solar:bell-bing-line-duotone' }}"
                                                    class="fs-3 text-primary"></iconify-icon>
                                            </span>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="fw-semibold fs-3 text-dark">
                                                        {{ $notif->data['title'] ?? 'Notifikasi' }}
                                                    </span>
                                                    @if (is_null($notif->read_at))
                                                        <span class="badge bg-success ms-2"
                                                            style="font-size: 0.7rem;">Baru</span>
                                                    @endif
                                                </div>
                                                <div class="fs-2 text-muted mt-1" style="white-space: normal;">
                                                    {{ $notif->data['message'] ?? '-' }}
                                                </div>
                                                <div class="fs-2 text-secondary mt-1">
                                                    <small>
                                                        {{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}
                                                    </small>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="dropdown-item text-muted text-center py-4">
                                            <iconify-icon icon="solar:bell-bing-line-duotone"
                                                class="fs-2 mb-2"></iconify-icon>
                                            <div>Tidak ada notifikasi.</div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </li>



                        <!-- ------------------------------- -->
                        <!-- start profile Dropdown -->
                        <!-- ------------------------------- -->
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative ms-6" href="javascript:void(0)" id="drop1"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="d-flex align-items-center flex-shrink-0">
                                    <div class="user-profile me-sm-3 me-2">
                                        <img src="{{ asset('template/images/profile/user-1.jpg') }}" width="45"
                                            class="rounded-circle" alt="">
                                    </div>
                                    <span class="d-sm-none d-block"><iconify-icon
                                            icon="solar:alt-arrow-down-line-duotone"></iconify-icon></span>

                                    <div class="d-none d-sm-block">
                                        <h6 class="fw-bold fs-4 mb-1 profile-name">
                                            {{ Auth::user()->nama }}
                                        </h6>
                                        <p class="fs-3 lh-base mb-0 profile-subtext">
                                            {{ Auth::user()->role }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up"
                                aria-labelledby="drop1">
                                <div class="profile-dropdown position-relative" data-simplebar>
                                    <div class="d-flex align-items-center justify-content-between pt-3 px-7">
                                        <h3 class="mb-0 fs-5">User Profile</h3>
                                        <button type="button" class="border-0 bg-transparent" aria-label="Close">
                                            <iconify-icon icon="solar:close-circle-line-duotone"
                                                class="fs-7 text-muted"></iconify-icon>
                                        </button>
                                    </div>

                                    <div class="d-flex align-items-center mx-7 py-9 border-bottom">
                                        <img src="{{ asset('template/images/profile/user-1.jpg') }}" alt="user"
                                            width="90" class="rounded-circle" />
                                        <div class="ms-4">
                                            <h4 class="mb-0 fs-5 fw-normal">{{ Auth::user()->nama }}</h4>
                                            <span class="text-muted">
                                                {{ Auth::user()->role }}
                                                @if (Auth::user()->role == 'Wali Korong' && Auth::user()->korong)
                                                    {{ Auth::user()->korong->nama_korong }}
                                                @endif
                                            </span>

                                            <p class="text-muted mb-0 mt-1 d-flex align-items-center">
                                                <iconify-icon icon="solar:mailbox-line-duotone"
                                                    class="fs-4 me-1"></iconify-icon>
                                                {{ Auth::user()->email }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="message-body">
                                        <a href="{{ route('profile-editprofile') }}"
                                            class="dropdown-item px-7 d-flex align-items-center py-6">
                                            <span class="btn px-3 py-2 bg-info-subtle rounded-1 text-info shadow-none">
                                                <iconify-icon icon="solar:wallet-2-line-duotone"
                                                    class="fs-7"></iconify-icon>
                                            </span>
                                            <div class="w-75 d-inline-block v-middle ps-3 ms-1">
                                                <h5 class="mb-0 mt-1 fs-4 fw-normal">
                                                    Profil Saya
                                                </h5>
                                                <span
                                                    class="fs-3 text-nowrap d-block fw-normal mt-1 text-muted">Pengatuan Akun</span>
                                            </div>
                                        </a>

                                    </div>

                                    <div class="py-6 px-7 mb-1">
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary w-100">Log Out</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- ------------------------------- -->
                        <!-- end profile Dropdown -->
                        <!-- ------------------------------- -->
                    </ul>
                </div>
            </div>
        </nav>
        <!--  Mobilenavbar -->
    </div>
</header>
