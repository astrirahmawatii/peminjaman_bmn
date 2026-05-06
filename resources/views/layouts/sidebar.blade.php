<aside class="left-sidebar">

    <div class="scroll-sidebar">

        <nav class="sidebar-nav">

            <ul id="sidebarnav">

                <li class="nav-small-cap">
                    <span class="hide-menu">MENU UTAMA</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark"
                       href="{{ route('dashboard.index') }}">
                        <i class="mdi mdi-view-dashboard text-warning"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <li class="nav-small-cap">
                    <span class="hide-menu">KELOLA DATA</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark"
                       href="{{ route('pegawai.index') }}">
                        <i class="mdi mdi-account text-warning"></i>
                        <span class="hide-menu">Data Pegawai</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark"
                       href="{{ route('barang.index') }}">
                        <i class="mdi mdi-cube-outline text-warning"></i>
                        <span class="hide-menu">Data Barang</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark"
                       href="{{ route('admin.index') }}">
                        <i class="mdi mdi-account-circle text-warning"></i>
                        <span class="hide-menu">Data Admin</span>
                    </a>
                </li>

                <li class="nav-small-cap">
                    <span class="hide-menu">TRANSAKSI</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark"
                       href="{{ route('surat_peminjaman.index') }}">
                        <i class="mdi mdi-file-document text-warning"></i>
                        <span class="hide-menu">Surat Peminjaman</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark"
                       href="{{ route('detail_peminjaman.index') }}">
                        <i class="mdi mdi-truck-delivery text-warning"></i>
                        <span class="hide-menu">Detail Peminjaman</span>
                    </a>
                </li>

                <li class="nav-small-cap">
                    <span class="hide-menu">SESI</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark"
                       href="#"
                       onclick="confirmLogout(event)">
                        <i class="mdi mdi-logout text-warning"></i>
                        <span class="hide-menu">Logout</span>
                    </a>
                </li>

                <form id="logout-form"
                      action="{{ route('logout') }}"
                      method="POST"
                      style="display:none;">
                    @csrf
                </form>

            </ul>

        </nav>

    </div>

</aside>