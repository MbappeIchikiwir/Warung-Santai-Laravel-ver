<div class="side-content-wrap">
    <div class="sidebar-left open rtl-ps-none" data-perfect-scrollbar data-suppress-scroll-x="true">
        <ul class="navigation-left">

            <li class="nav-item {{ request()->is('siapsoft/*') ? 'active' : '' }}" data-item="siapsoft">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Home1"></i>
                    <span class=" nav-text">Siapsoft</span>
                </a>
                <div class="triangle"></div>
            </li>
            <li class="nav-item {{ request()->is('proses/*') ? 'active' : '' }}" data-item="proses">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Sand-watch"></i>
                    <span class="nav-text">Proses</span>
                </a>
                <div class="triangle"></div>
            </li>
            <li class="nav-item {{ request()->is('report/*') ? 'active' : '' }}" data-item="report">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Receipt-4"></i>
                    <span class="nav-text">Report</span>
                </a>
                <div class="triangle"></div>
            </li>

            <!-- <li class="nav-item">
                <a class="nav-item-hold" href="http://demos.ui-lib.com/gull-html-doc/" target="_blank">
                    <i class="nav-icon i-Safe-Box1"></i>
                    <span class="nav-text">Doc</span>
                </a>
                <div class="triangle"></div>
            </li> -->
        </ul>
    </div>

    <div class="sidebar-left-secondary rtl-ps-none" data-perfect-scrollbar data-suppress-scroll-x="true">
        @include('sidebar.siapsoft')
        @include('sidebar.proses')
        @include('sidebar.report')
    </div>
    <div class="sidebar-overlay"></div>
</div>
<!--=============== Left side End ================-->