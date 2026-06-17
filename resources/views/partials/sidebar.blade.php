<div class="position-fixed top-0 start-0 vh-100 bg-dark text-white p-4"
     style="width:250px;">

    <h4 class="fw-bold mb-5">
        🎓 StudentHub AI
    </h4>

    <ul class="nav flex-column">

        <li class="nav-item mb-3">
            <a href="/dashboard"
               class="nav-link text-white">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item mb-3">
            <a href="/schedules"
               class="nav-link text-white">
                <i class="bi bi-calendar-week"></i>
                Jadwal Kuliah
            </a>
        </li>

        <li class="nav-item mb-3">
            <a href="/assignments"
               class="nav-link text-white">
                <i class="bi bi-journal-text"></i>
                Tugas
            </a>
        </li>

        <li class="nav-item mb-3">
            <a href="/files"
               class="nav-link text-white {{ request()->is('files*') ? 'active fw-bold bg-primary bg-opacity-25 rounded' : '' }}">
                <i class="bi bi-folder"></i>
                Repository File
            </a>
        </li>

        <li class="nav-item mb-3">
            <a href="/portfolio"
               class="nav-link text-white {{ request()->is('portfolio*') ? 'active fw-bold bg-primary bg-opacity-25 rounded' : '' }}">
                <i class="bi bi-person-badge"></i>
                Portofolio
            </a>
        </li>

        <li class="nav-item mb-3">
            <a href="/chats"
               class="nav-link text-white {{ request()->is('chats*') ? 'active fw-bold bg-primary bg-opacity-25 rounded' : '' }}">
                <i class="bi bi-robot"></i>
                AI Assistant
            </a>
        </li>

        <hr>

        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="btn btn-danger w-100">
                    Logout
                </button>
            </form>
        </li>

    </ul>

</div>