<aside class="page-sidebar">
    <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
    <div class="main-sidebar" id="main-sidebar">
        <ul class="sidebar-menu" id="simple-bar">
            <li class="pin-title sidebar-main-title">
                <div>
                    <h5 class="sidebar-title f-w-700">Pinned</h5>
                </div>
            </li>
            {{-- <li class="sidebar-main-title">
                <div>
                    <h5 class="lan-1 f-w-700 sidebar-title">General</h5>
                </div>
            </li>
            <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i>
                <a class="sidebar-link" href="{{ route('dashboard.index') }}">
                    <i class="fi fi-rr-home"></i>
                    <h6 class="f-w-600">Dashboard</h6>
                </a>
            </li> --}}


            <li class="sidebar-main-title">
                <div>
                    <h5 class="f-w-700 sidebar-title pt-3">Application</h5>
                </div>
            </li>
            <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i>
                <a class="sidebar-link"
                    href="{{ route('dashboard.index') }}">
                    <i class="fi fi-rr-house-chimney"></i>
                    <h6 class="f-w-600">Home</h6>
                </a>
            </li>
            <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i>
                <a class="sidebar-link"
                    href="{{ route('reference.index') }}">
                    <i class="fi fi-rr-document"></i>
                    <h6 class="f-w-600">Reference</h6>
                </a>
            </li>
            <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i>
                <a class="sidebar-link"
                    href="{{ route('analisisData.index') }}">
                    <i class="fi fi-rr-chart-line-up"></i>
                    <h6 class="f-w-600">Analisis Data</h6>
                </a>
            </li>
            <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i>
                <a class="sidebar-link"
                    href="{{ route('historyEntri.index') }}">
                    <i class="fi fi-rr-time-past"></i>
                    <h6 class="f-w-600">Histori Entri</h6>
                </a>
            </li>
            <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i>
                <a class="sidebar-link"
                    href="{{ route('logout') }}">
                    <i class="fi fi-rr-exit"></i>
                    <h6 class="f-w-600">Logout</h6>
                </a>
            </li>
        </ul>
    </div>
    <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
</aside>
