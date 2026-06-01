<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        <img src="/assets-template/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Reporting</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                @if(auth()->user()->is_admin == 1)

                <li class="nav-item">
                    <a href="{{ route('admin') }}" class="nav-link
                    {{ request()->is('admins/home') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Home
                        </p>
                    </a>
                </li>

                <li class="nav-header">TICKETING</li>
                <li class="nav-item">
                    <a href="{{ route('adm.ticket') }}" class="nav-link
                    {{ request()->is('admins/ticket') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-ticket-alt"></i>
                        <p>
                            Table Ticket
                        </p>
                    </a>
                </li>


                @endif

                <li class="nav-item">
                    <a href="{{ route('adm.verifikasi.pembayaran') }}" class="nav-link
                    {{ request()->is('admins/verifikasi-pembayaran') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>
                            Verifikasi Pembayaran
                        </p>
                    </a>
                </li>

                

                <li class="nav-item has-treeview
                    {{ request()->is('changePassword') ? 'menu-open' : '' }}
                ">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            Account
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                    
                        <li class="nav-item">
                            <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Logout</p>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>










            </ul>
        </nav>
    </div>
</aside>