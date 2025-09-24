<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">



    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- Beranda -->
        <li class="nav-item">
            <a class="nav-link {{ Request::is('dashboard') ? '' : 'collapsed' }}" href="/dashboard">
                <i class="bi bi-bank"></i>
                <span>Beranda</span>
            </a>
        </li>
        @if(auth()->user()->role_id == 1)
            <!-- Data Master -->
            <li class="nav-item">
                <a class="nav-link {{ Request::is('perangkat*', 'jenissurat*', 'agenda*', 'ruangan*', 'lembaga*', 'pimpinan*') ? '' : 'collapsed' }}"
                    data-bs-target="#data-master-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Data Master</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="data-master-nav"
                    class="nav-content collapse {{ Request::is('perangkat*', 'jenissurat*', 'agenda*', 'ruangan*', 'lembaga*', 'pimpinan*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <!-- <li>
                                                    <a href="/perangkat" class="{{ Request::is('perangkat*') ? 'active' : '' }}">
                                                        <i class="bi bi-circle"></i><span>Perangkat</span>
                                                    </a>
                                                </li> -->
                    <li>
                        <a href="/jenissurat" class="{{ Request::is('jenissurat*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Jenis Surat</span>
                        </a>
                    </li>
                    <!-- <li>
                                                    <a href="/agenda" class="{{ Request::is('agenda*') ? 'active' : '' }}">
                                                        <i class="bi bi-circle"></i><span>Agenda Rapat</span>
                                                    </a>
                                                </li> -->
                    <li>
                        <a href="/ruangan" class="{{ Request::is('ruangan*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Ruangan</span>
                        </a>
                    </li>
                    <li>
                        <a href="/lembaga" class="{{ Request::is('lembaga*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Lembaga</span>
                        </a>
                    </li>
                    <li>
                        <a href="/pimpinan" class="{{ Request::is('pimpinan*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Pimpinan</span>
                        </a>
                    </li>
                    <li>
                        <a href="/peserta" class="{{ Request::is('peserta*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Peserta</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Surat -->
            <li class="nav-item">
                <a class="nav-link {{ Request::is('jenissurat*', 'surat*', 'suratmasuk*', 'suratkeluar*') ? '' : 'collapsed' }}"
                    data-bs-target="#surat-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Surat</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="surat-nav"
                    class="nav-content collapse {{ Request::is('jenissurat*', 'surat*', 'suratmasuk*', 'suratkeluar*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">

                    <li>
                        <a href="/surat" class="{{ Request::is('surat*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Surat</span>
                        </a>
                    </li>
                   
                </ul>
            </li>

            <!-- Rapat -->
            <li class="nav-item">
                <a class="nav-link {{ Request::is('rapat*', 'agenda*', 'peserta*', 'absensi*', 'penugasan*', 'notulensi*') ? '' : 'collapsed' }}"
                    data-bs-target="#rapat-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Rapat</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="rapat-nav"
                    class="nav-content collapse {{ Request::is('rapat*', 'agenda*', 'peserta*', 'absensi*', 'penugasan*', 'notulensi*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="/rapat" class="{{ Request::is('rapat*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Rapat</span>
                        </a>
                    </li>
                    <li>
                        <a href="/agenda" class="{{ Request::is('agenda*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Agenda</span>
                        </a>
                    </li>
                    <!-- <li>
                            <a href="/peserta" class="{{ Request::is('peserta*') ? 'active' : '' }}">
                                <i class="bi bi-circle"></i><span>Peserta</span>
                            </a>
                        </li> -->
                    <li>
                        <a href="/absensi" class="{{ Request::is('absensi*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Absensi</span>
                        </a>
                    </li>
                    <li>
                        <a href="/penugasan" class="{{ Request::is('penugasan*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Penugasan</span>
                        </a>
                    </li>
                    <li>
                        <a href="/notulensi" class="{{ Request::is('notulensi*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Notulensi</span>
                        </a>
                    </li>
                </ul>
            </li>

          
            <!-- Laporan -->
            <li class="nav-item">
                <a class="nav-link {{ Request::is('laporan*') ? '' : 'collapsed' }}" data-bs-target="#laporan-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Laporan</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="laporan-nav" class="nav-content collapse {{ Request::is('laporan*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('laporan.surat_keluar') }}"
                            class="{{ Request::is('laporan/surat-keluar*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Surat </span>
                        </a>
                    </li>

                    <!-- Submenu Laporan Notulensi -->
                    <li>
                        <a href="/laporan/notulensi" class="{{ Request::is('laporan/notulensi') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Notulen</span>
                        </a>
                    </li>

                    <!-- Submenu Laporan Absensi -->
                    <li>
                        <a href="/laporan/absensi" class="{{ Request::is('laporan/absensi') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Absensi</span>
                        </a>
                    </li>

                    <!-- Submenu Laporan Anggaran -->
                    <li>
                        <a href="/laporan/anggaran" class="{{ Request::is('laporan/anggaran') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Anggaran</span>
                        </a>
                    </li>
                </ul>
            </li>


            <li class="nav-item">
                <a class="nav-link collapsed" href="/user">
                    <i class="bi bi-people-fill"></i>
                    <span>Manajemen User</span>
                </a>
            </li>
        @elseif(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
            <!-- Rapat -->
            <li class="nav-item">
                <a class="nav-link {{ Request::is('rapat*', 'agenda*', 'peserta*', 'absensi*', 'penugasan*', 'notulensi*') ? '' : 'collapsed' }}"
                    data-bs-target="#rapat-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Rapat</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="rapat-nav"
                    class="nav-content collapse {{ Request::is('rapat*', 'agenda*', 'peserta*', 'absensi*', 'penugasan*', 'notulensi*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="/rapat" class="{{ Request::is('rapat*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Rapat</span>
                        </a>
                    </li>
                    <li>
                        <a href="/agenda" class="{{ Request::is('agenda*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Agenda</span>
                        </a>
                    </li>
                    <li>
                        <a href="/penugasan" class="{{ Request::is('penugasan*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Penugasan</span>
                        </a>
                    </li>

                </ul>
            </li>
            <!-- Laporan -->
            <li class="nav-item">
                <a class="nav-link {{ Request::is('laporan*') ? '' : 'collapsed' }}" data-bs-target="#laporan-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Laporan</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="laporan-nav" class="nav-content collapse {{ Request::is('laporan*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('laporan.surat_keluar') }}"
                            class="{{ Request::is('laporan/surat-keluar*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Surat </span>
                        </a>
                    </li>

                    <!-- Submenu Laporan Notulensi -->
                    <li>
                        <a href="/laporan/notulensi" class="{{ Request::is('laporan/notulensi') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Notulen</span>
                        </a>
                    </li>

                    <!-- Submenu Laporan Absensi -->
                    <li>
                        <a href="/laporan/absensi" class="{{ Request::is('laporan/absensi') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Absensi</span>
                        </a>
                    </li>

                    <!-- Submenu Laporan Anggaran -->
                    <li>
                        <a href="/laporan/anggaran" class="{{ Request::is('laporan/anggaran') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Anggaran</span>
                        </a>
                    </li>

                </ul>
            </li>



        @elseif(auth()->user()->role_id == 2)
            <!-- Laporan -->

        @elseif(auth()->user()->role_id == 1 || auth()->user()->role_id == 3)
            <!-- Rapat -->
            <li class="nav-item">
                <a class="nav-link {{ Request::is('rapat*', 'agenda*', 'peserta*', 'absensi*', 'penugasan*', 'notulensi*') ? '' : 'collapsed' }}"
                    data-bs-target="#rapat-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Rapat</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="rapat-nav"
                    class="nav-content collapse {{ Request::is('rapat*', 'agenda*', 'peserta*', 'absensi*', 'penugasan*', 'notulensi*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="/agenda" class="{{ Request::is('agenda*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Agenda</span>
                        </a>
                    </li>


                </ul>
            </li>
            <!-- Anggaran -->
            <li class="nav-item">
                <a class="nav-link {{ Request::is('anggaran*', 'laporananggaran*') ? '' : 'collapsed' }}"
                    data-bs-target="#anggaran-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Anggaran</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="anggaran-nav"
                    class="nav-content collapse {{ Request::is('anggaran*', 'laporananggaran*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="/anggaran" class="{{ Request::is('anggaran*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Anggaran Rapat</span>
                        </a>
                    </li>

                </ul>
            </li>
            <!-- Laporan -->
            <li class="nav-item">
                <a class="nav-link {{ Request::is('laporan*') ? '' : 'collapsed' }}" data-bs-target="#laporan-nav"
                    data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Laporan</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="laporan-nav" class="nav-content collapse {{ Request::is('laporan*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">

                    <!-- Submenu Laporan Anggaran -->
                    <li>
                        <a href="/laporan/anggaran" class="{{ Request::is('laporan/anggaran') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Anggaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="/laporan/absensi" class="{{ Request::is('laporan/absensi') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Laporan Absensi</span>
                        </a>
                    </li>
                </ul>
            </li>
        @elseif(auth()->user()->role_id == 4)
            <li class="nav-item">
                <a class="nav-link {{ Request::is('rapat*', 'agenda*', 'peserta*', 'absensi*', 'penugasan*', 'notulensi*') ? '' : 'collapsed' }}"
                    data-bs-target="#rapat-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-layout-text-window-reverse"></i><span>Rapat</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="rapat-nav"
                    class="nav-content collapse {{ Request::is('rapat*', 'agenda*', 'peserta*', 'absensi*', 'penugasan*', 'notulensi*') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">


                    <li>
                        <a href="/agenda" class="{{ Request::is('agenda*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Agenda</span>
                        </a>
                    </li>

                    <li>
                        <a href="/absensi" class="{{ Request::is('absensi*') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Absensi</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('tugas.saya') }}" class="{{ Request::routeIs('tugas.saya') ? 'active' : '' }}">
                            <i class="bi bi-circle"></i><span>Tugas Saya</span>
                        </a>
                    </li>
                </ul>
            </li>

        @endif
        <!-- Logout -->
        <li class="nav-link {{ Request::is('user*') ? '' : 'collapsed' }}">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="nav-link collapsed" href="{{ route('logout') }}"
                    onclick="event.preventDefault();this.closest('form').submit();">
                    <i class="bi bi-easel"></i>
                    <span>Logut</span>
                </a>
            </form>
        </li>

    </ul>
</aside>