<div class="horizontal-bar-wrap">
    <div class="header-topnav">
        <div class="container-fluid">
            <div class=" topnav rtl-ps-none" id="" data-perfect-scrollbar data-suppress-scroll-x="true">
                <ul class="menu float-left">
                    <li class="{{ request()->is('starter/*') ? 'active' : '' }}">

                        <div>


                            <div>
                                <label class="toggle" for="drop-2">

                                    Starter Kits
                                </label>
                                <a href="#">
                                    <i class="nav-icon mr-2 i-Bar-Chart"></i>
                                    Starter Kits
                                </a>

                                <input type="checkbox" id="drop-2">
                                <ul>

                                    <li class="nav-item ">
                                        <a class="{{ Route::currentRouteName()=='dashboard' ? 'open' : '' }}" href="{{route('dashboard')}}">
                                            <i class="nav-icon mr-2 i-Clock-3"></i>
                                            <span class="item-name">Dashboard</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{route('normal')}}" class="{{ Route::currentRouteName()=='normal' ? 'open' : '' }}">
                                            <i class="nav-icon mr-2 i-Clock-4"></i>
                                            <span class="item-name">Normal</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="{{ Route::currentRouteName()=='compact' ? 'open' : '' }}" href="{{route('compact')}}">
                                            <i class="nav-icon mr-2 i-Over-Time"></i>
                                            <span class="item-name">Compact</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="{{ Route::currentRouteName()=='horizontal' ? 'open' : '' }}" href="{{route('horizontal')}}">
                                            <i class="nav-icon mr-2 i-Clock"></i>
                                            <span class="item-name">Horizontal</span>
                                        </a>
                                    </li>
                                    <li class="nav-item dropdown-sidemenu">
                                        <a>
                                            <i class="nav-icon i-Receipt"></i>
                                            <span class="item-name">Task Manager <span class=" ml-2 badge badge-pill badge-danger">New</span></span>
                                            <i class="dd-arrow i-Arrow-Down"></i>
                                        </a>
                                        <!-- <ul class="submenu">
                                            <li>
                                                <a class="{{ Route::currentRouteName()=='task-manager' ? 'open' : '' }}" href="{{route('task-manager')}}">
                                                    <i class="nav-icon i-Receipt"></i>
                                                    <span class="item-name">Task manager</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="{{ Route::currentRouteName()=='task-manager-list' ? 'open' : '' }}" href="{{route('task-manager-list')}}">
                                                    <i class="nav-icon i-Receipt-4"></i>
                                                    <span class="item-name">Task manager list</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="{{ Route::currentRouteName()=='toDo' ? 'open' : '' }}" href="{{route('toDo')}}">
                                                    <i class="nav-icon i-Receipt-4"></i>
                                                    <span class="item-name">Minimal ToDo</span>
                                                </a>
                                            </li>
                                            <li></li>
                                        </ul> -->
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>





                </ul>


            </div>
        </div>
    </div>

</div>
<!--=============== Horizontal bar End ================-->