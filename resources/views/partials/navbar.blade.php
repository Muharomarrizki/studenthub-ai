<nav class="navbar bg-white shadow-sm fixed-top"
     style="left:250px;height:70px;">

    <div class="container-fluid">

        <h5 class="fw-bold mb-0">
            Welcome, {{ Auth::user()->name }}
        </h5>

        <div>

            <span class="text-secondary">
                {{ now()->format('d M Y') }}
            </span>

        </div>

    </div>

</nav>