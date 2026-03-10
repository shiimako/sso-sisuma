<!-- Sidebar Start -->
<div class="sidebar pe-4 pb-3 d-flex flex-column">
    <nav class="navbar bg-light navbar-light">
        <a class="navbar-brand mx-4 mb-3">
            <h3><img width="35px" style="margin-right: 10px; color: #2d3748;" src="{{ asset('img/jkb_logo.png') }}"
                    alt="logo jkb"> Arsip Surat
            </h3>
        </a>
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                @php
                $pic = auth()->user()->profile_picture;
                $isUrl = filter_var($pic, FILTER_VALIDATE_URL);
                @endphp

                <img class="rounded-circle"
                    src="{{ $isUrl ? $pic 
                        : ($pic ? asset('storage/profile_pictures/' . $pic) : asset('dashmin/img/user.png')) 
                        }}"
                    alt="" style="width: 40px; height: 40px;">
                <div
                    class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                </div>
            </div>
            <div class="ms-3">
                <h6 class="mb-0">{{ auth()->user()->nama_pemilik }}</h6>
                <span>{{ auth()->user()->username }}</span>
            </div>
        </div>
        <div class="navbar-nav w-100">
            <a href="/dashboard/mahasiswa" class="nav-item nav-link {{ Request::is('dashboard') ? 'active' : '' }}"><i
                    class='fas fa-clipboard-list me-2'></i>Dashboard</a>
            <div class="nav-item dropdown">
                <a href="#"
                    class="nav-link dropdown-toggle {{ Request::is('pernyataans') || Request::is('pelanggarans') ? 'active' : '' }}"
                    data-bs-toggle="dropdown"><i class="far fa-file-alt me-2"></i>Surat</a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="/dashboard/mahasiswa/pernyataan-magang"
                        class="dropdown-item {{ Request::is('dashboard/mahasiswa/pernyataan-magang*') ? 'active' : '' }}">
                        Surat Pernyataan Magang</a>
                    <a href="/dashboard/mahasiswa/pelanggaran-akademik"
                        class="dropdown-item {{ Request::is('dashboard/mahasiswa/pelanggaran-akademik*') ? 'active' : '' }}">
                        Surat Pelanggaran Peraturan Akademik</a>
                    <a href="/dashboard/mahasiswa/pengunduran-diri"
                        class="dropdown-item {{ Request::is('dashboard/mahasiswa/pengunduran-diri*') ? 'active' : '' }}">
                        Surat Pengunduran
                        Diri</a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Copyright Section -->
    <div class="mt-auto text-center py-3"
        style="font-size: 12px; color: #888; background-color: #f8f9fa; border-top: 1px solid #ddd;">
        <p style="font-size: 14px; color: #555; font-weight: 500; letter-spacing: 0.5px;">
            &copy; 2024 Arsip Surat. All Rights Reserved.
        </p>
    </div>
</div>
<!-- Sidebar End -->
