<ul class="childNav" data-parent="report">
    <li class="nav-item">
        <a class="{{ Route::currentRouteName()=='vreportpayments' ? 'open' : '' }}" href="{{route('vreportpayments')}}">
            <i class="nav-icon i-Letter-Open"></i>
            <span class="item-name">Payments</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="{{ Route::currentRouteName()=='vreportcheckouts' ? 'open' : '' }}" href="{{route('vreportcheckouts')}}">
            <i class="nav-icon i-Letter-Open"></i>
            <span class="item-name">Checkouts</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="{{ Route::currentRouteName()=='vreportcheckoutsdisc' ? 'open' : '' }}" href="{{route('vreportcheckoutsdisc')}}">
            <i class="nav-icon i-Letter-Open"></i>
            <span class="item-name">Checkouts Discounts</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="{{ Route::currentRouteName()=='vreportitems' ? 'open' : '' }}" href="{{route('vreportitems')}}">
            <i class="nav-icon i-Letter-Open"></i>
            <span class="item-name">Items</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="{{ Route::currentRouteName()=='vreportcategories' ? 'open' : '' }}" href="{{route('vreportcategories')}}">
            <i class="nav-icon i-Letter-Open"></i>
            <span class="item-name">Categories</span>
        </a>
    </li>


    <!-- <li class="nav-item dropdown-sidemenu">
        <a>
            <i class="nav-icon i-Receipt"></i>
            <span class="item-name">Task Manager <span class=" ml-2 badge badge-pill badge-danger">New</span></span>
            <i class="dd-arrow i-Arrow-Down"></i>
        </a>
        <ul class="submenu">
            <li>
                <a class="{{ Route::currentRouteName()=='task-manager' ? 'open' : '' }}" href="{{--route('task-manager')--}}">
                    <i class="nav-icon i-Receipt"></i>
                    <span class="item-name">Task manager</span>
                </a>
            </li>
            <li>
                <a class="{{ Route::currentRouteName()=='task-manager-list' ? 'open' : '' }}" href="{{--route('task-manager-list')--}}">
                    <i class="nav-icon i-Receipt-4"></i>
                    <span class="item-name">Task manager list</span>
                </a>
            </li>
            <li>
                <a class="{{ Route::currentRouteName()=='toDo' ? 'open' : '' }}" href="{{--route('toDo')--}}">
                    <i class="nav-icon i-Receipt-4"></i>
                    <span class="item-name">Minimal ToDo</span>
                </a>
            </li>
            <li></li>
        </ul>
    </li> -->
</ul>