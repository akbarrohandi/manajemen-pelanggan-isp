<div class="sidebar">

    <div class="sidebar-header">

        <img
            src="{{ asset('assets/images/logo.png') }}"
            class="logo-img">

        <div class="sidebar-title">

            MANAJEMEN <br>
            PELANGGAN ISP

        </div>

    </div>

    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="bi bi-house"></i>
                Dashboard

            </a>
        </li>

        @if(Auth::check() && Auth::user()->role == 'administrator')

        <li>
            <a href="{{ route('user.index') }}"
               class="{{ request()->routeIs('user.*') ? 'active' : '' }}">

                <i class="bi bi-person"></i>
                User

            </a>
        </li>

        @endif

        <li>
            <a href="{{ route('pelanggan.index') }}"
               class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>
                Pelanggan

            </a>
        </li>

        <li>
            <a href="{{ route('tagihan.index') }}"
               class="{{ request()->routeIs('tagihan.*') ? 'active' : '' }}">

                <i class="bi bi-receipt"></i>
                Tagihan

            </a>
        </li>

        <li>

            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button
                    type="submit"
                    class="btn text-white w-100 text-start">

                    <i class="bi bi-box-arrow-right"></i>
                    Logout

                </button>

            </form>

        </li>

    </ul>

    <div class="sidebar-footer">

        <div class="sidebar-copyright">

            © 2026 Oxynet ISP<br>
            All Rights Reserved

        </div>

    </div>

</div>