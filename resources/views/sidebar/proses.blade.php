<ul class="childNav" data-parent="proses">
    <li class="nav-item">
        <a class="{{ Route::currentRouteName()=='vprosespayments' ? 'open' : '' }}" href="{{route('vprosespayments')}}">
            <i class="nav-icon i-Gear"></i>
            <span class="item-name">Payments</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="{{ Route::currentRouteName()=='vprosesitems' ? 'open' : '' }}" href="{{route('vprosesitems')}}">
            <i class="nav-icon i-Gear"></i>
            <span class="item-name">Items</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="{{ Route::currentRouteName()=='vprosescategories' ? 'open' : '' }}" href="{{route('vprosescategories')}}">
            <i class="nav-icon i-Gear"></i>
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