<style>
    .nav-item .nav-link.active {
        color: #6e707e !important;
        background-color: #eee !important;
    }
    
    .nav-item .nav-link.active * {
        color: #6e707e !important; 
    }
</style>
<ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center text-light" href="">
        <div class="sidebar-brand-icon">
            Student Dashboard
        </div> 
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link {{ request()->is('authority/student_dashboard') ? 'active' : '' }}"
            href="{{ route('backend.student.dashboard') }}">
            <i class="fab fa-fw fa-wpforms"></i>
            <span>{{ __('sidebar.dashboard') }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->is('authority/student_dashboard/profile') ? 'active' : '' }}"
            href="{{ route('backend.student.dashboard.profile') }}">
            <i class="fab fa-fw fa-wpforms"></i>
            <span>{{ __('sidebar.profile') }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->is('authority/student_dashboard/fees') ? 'active' : '' }}"
            href="{{ route('backend.student.dashboard.fees') }}">
            <i class="fab fa-fw fa-wpforms"></i>
            <span>{{ __('sidebar.fee_list') }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->is('student/homework') ? 'active' : '' }}"
            href="{{ route('students.homework') }}">
            <i class="fab fa-fw fa-wpforms"></i>
            <span>{{ __('sidebar.homework') }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->is('student/assignment') ? 'active' : '' }}"
            href="{{ route('students.assignment') }}">
            <i class="fab fa-fw fa-wpforms"></i>
            <span>{{ __('sidebar.assignment') }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->is('authority/student_dashboard/exam') ? 'active' : '' }}"
            href="{{ route('backend.student.dashboard.exam') }}">
            <i class="fab fa-fw fa-wpforms"></i>
            <span>{{ __('Exam') }}</span>
        </a>
    </li>
    <li class="nav-item mt-2">
        <a class="nav-link" href="#">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-block">
                    <i class="fa fa-logout"></i>
                    Logout
                </button>
            </form>
        </a>
    </li>




</ul>
