@php
    $curr_route = request()->route()->getName();

    $dashActive = in_array($curr_route, ['home']) ? 'active' : '';
    $formActive = in_array($curr_route, ['formRead', 'formQuestion']) ? 'active' : '';
    $reportActive = in_array($curr_route, ['reportRead', 'reportViewSurvey']) ? 'active' : '';
    $userActive = in_array($curr_route, ['userRead']) ? 'active' : '';
@endphp
       <aside class="main-sidebar sidebar-green-primary elevation-4">
    <!-- Administrator logo -->
    <div style="margin-top: 20px;"></div>
    <a href="#" class="brand-link d-flex">
        <img src="{{ asset ('style/img/user.png') }}" alt="logo" class="brand-image img-circle elevation-3  ml-2">
        <span class="brand-text font-weight-light ml-3"><strong>Administrator</strong></span>
    </a>

    <!--End of Administrator Logo -->


    <div style="padding-bottom: 50px;"></div>

    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

    <li class="nav-item">
        <a href="{{ route('home') }}" class="nav-link  {{ $dashActive }}">
            <i class="nav-icon fas fa-th"></i>
            <p>
                Dashboard
            </p>
        </a>


    <li class="nav-item">
        <a href="{{ route('formRead') }}" class="nav-link  {{ $formActive }}">
            <i class="nav-icon fas fa-solid fa-clipboard"></i>
            <p>
                Forms
            </p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('reportRead') }}" class="nav-link {{ $reportActive }}">
            <i class="nav-icon fas fa-clipboard-list"></i>
            <p>
                Evaluation Report
            </p>
        </a>
    </li>
    
    <li class="nav-item">
        <a href="{{ route('logout') }}" class="nav-link">
            <i class="nav-icon fas fa-power-off"></i>
            <p>
                Logout
            </p>
        </a>
    </li>
</ul>
</aside>