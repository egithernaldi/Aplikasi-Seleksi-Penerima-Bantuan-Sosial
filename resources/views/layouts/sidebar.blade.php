<aside class="left-sidebar with-vertical">
    <div class="d-flex justify-content-between px-2 mt-3 mb-2">
        <span class="badge text-primary fw-bold" style="font-size: 1.49rem;">
            <iconify-icon icon="solar:star-bold-duotone" class="fs-6"></iconify-icon>
            <strong class="hide-menu ps-1">Smart Decision</strong>
        </span>
    </div>

    <div class="scroll-sidebar" id="sidebarScroll" data-simplebar>
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="mb-0">
                <li class="nav-small-cap">
                    <iconify-icon icon="solar:menu-dots-bold-duotone" class="nav-small-cap-icon fs-5"></iconify-icon>
                    <span class="hide-menu">Home</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link sidebar-link primary-hover-bg {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        <span class="aside-icon p-2 bg-primary-subtle rounded-1">
                            <iconify-icon icon="solar:screencast-2-line-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Dashboard</span>
                    </a>
                </li>

                <li class="nav-small-cap">
                    <iconify-icon icon="solar:menu-dots-bold-duotone" class="nav-small-cap-icon fs-5"></iconify-icon>
                    <span class="hide-menu">Data Penilaian</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link indigo-hover-bg {{ request()->routeIs('warga-*') ? 'active' : '' }}"
                       href="{{ route('warga-index') }}">
                        <span class="aside-icon p-2 bg-indigo-subtle rounded-1">
                            <iconify-icon icon="solar:people-nearby-bold-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Data Warga</span>
                    </a>
                </li>

                @if(in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Nagari']))
                <li class="sidebar-item">
                    <a class="sidebar-link indigo-hover-bg {{ request()->routeIs('bantuan-*') ? 'active' : '' }}"
                       href="{{ route('bantuan-index') }}">
                        <span class="aside-icon p-2 bg-indigo-subtle rounded-1">
                            <iconify-icon icon="solar:clipboard-list-bold-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Data Bantuan</span>
                    </a>
                </li>
                @endif

                
                @if(in_array(auth()->user()->role, ['Sekretaris Nagari', 'Kasi Kesejahteraan']))
                <li class="sidebar-item">
                    <a class="sidebar-link indigo-hover-bg {{ request()->routeIs('kriteria-*') ? 'active' : '' }}"
                       href="{{ route('kriteria-index') }}">
                        <span class="aside-icon p-2 bg-indigo-subtle rounded-1">
                            <iconify-icon icon="solar:checklist-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Data Kriteria</span>
                    </a>
                </li>
                @endif

                @if(auth()->user()->role !== 'Wali Korong')
                <li class="sidebar-item">
                    <a class="sidebar-link indigo-hover-bg {{ request()->routeIs('periode-*') ? 'active' : '' }}"
                       href="{{ route('periode-index') }}">
                        <span class="aside-icon p-2 bg-indigo-subtle rounded-1">
                            <iconify-icon icon="solar:server-square-update-bold-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Data Periode</span>
                    </a>
                </li>
                @endif

                {{-- @if(auth()->user()->role !== 'Wali Korong') --}}
                @if(in_array(auth()->user()->role, ['Sekretaris Nagari', 'Wali Korong', 'Wali Nagari']))
                <li class="nav-small-cap">
                    <iconify-icon icon="solar:menu-dots-bold-duotone" class="nav-small-cap-icon fs-5"></iconify-icon>
                    <span class="hide-menu">Proses Penilaian</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link danger-hover-bg {{ request()->routeIs('kandidat-*') ? 'active' : '' }}"
                       href="{{ route('kandidat-index') }}">
                        <span class="aside-icon p-2 bg-danger-subtle rounded-1">
                            <iconify-icon icon="solar:users-group-rounded-outline" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Data Calon Penerima</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link danger-hover-bg {{ request()->routeIs('penilaian-*') ? 'active' : '' }}"
                       href="{{ route('penilaian-index') }}">
                        <span class="aside-icon p-2 bg-danger-subtle rounded-1">
                            <iconify-icon icon="solar:add-square-bold" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Penilaian</span>
                    </a>
                </li>
                @endif

                <li class="nav-small-cap">
                    <iconify-icon icon="solar:menu-dots-bold-duotone" class="nav-small-cap-icon fs-5"></iconify-icon>
                    <span class="hide-menu">Metode Penilaian</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link secondary-hover-bg {{ request()->routeIs('saw-*') ? 'active' : '' }}"
                       href="{{ route('saw-index') }}">
                        <span class="aside-icon p-2 bg-danger-subtle rounded-1">
                            <iconify-icon icon="solar:hashtag-circle-bold-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Metode SAW</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link secondary-hover-bg {{ request()->routeIs('topsis-*') ? 'active' : '' }}"
                       href="{{ route('topsis-index') }}">
                        <span class="aside-icon p-2 bg-danger-subtle rounded-1">
                            <iconify-icon icon="solar:hashtag-circle-bold-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Metode TOPSIS</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link secondary-hover-bg {{ request()->routeIs('maut-*') ? 'active' : '' }}"
                       href="{{ route('maut-index') }}">
                        <span class="aside-icon p-2 bg-danger-subtle rounded-1">
                            <iconify-icon icon="solar:hashtag-circle-bold-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Metode MAUT</span>
                    </a>
                </li>

                
                <li class="nav-small-cap">
                    <iconify-icon icon="solar:menu-dots-bold-duotone" class="nav-small-cap-icon fs-5"></iconify-icon>
                    <span class="hide-menu">Hasil Penilaian</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link indigo-hover-bg {{ request()->routeIs('penerima-bantuan-*') ? 'active' : '' }}"
                       href="{{ route('penerima-bantuan-index') }}">
                        <span class="aside-icon p-2 bg-indigo-subtle rounded-1">
                            <iconify-icon icon="solar:mailbox-line-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Hasil Akhir</span>
                    </a>
                </li>

                @if(auth()->user()->role === 'Sekretaris Nagari')
                <li class="nav-small-cap">
                    <iconify-icon icon="solar:menu-dots-bold-duotone" class="nav-small-cap-icon fs-5"></iconify-icon>
                    <span class="hide-menu">Apps</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link indigo-hover-bg {{ request()->routeIs('profile-*') ? 'active' : '' }}"
                       href="{{ route('profile-index') }}">
                        <span class="aside-icon p-2 bg-indigo-subtle rounded-1">
                            <iconify-icon icon="solar:shield-user-bold-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu ps-1">Data Pengguna</span>
                    </a>
                    <a class="sidebar-link indigo-hover-bg {{ request()->routeIs('korong-*') ? 'active' : '' }}"
                        href="{{ route('korong-index') }}">
                         <span class="aside-icon p-2 bg-indigo-subtle rounded-1">
                             <iconify-icon icon="solar:shield-user-bold-duotone" class="fs-6"></iconify-icon>
                         </span>
                         <span class="hide-menu ps-1">Data Korong</span>
                     </a>
                </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>