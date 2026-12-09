<nav class="navbar navbar-expand-md navbar-dark app-navbar"
     aria-label="Main navigation">

    <div class="container">

        {{-- Application branding --}}
        <a class="navbar-brand d-flex align-items-center"
           href="{{ route('tasks.index') }}">

            <img
                src="{{ asset('images/logo.svg') }}"
                alt=""
                class="app-logo mr-2"
                width="36"
                height="36"
            >

            <span>Task Manager</span>

        </a>

        {{-- Mobile navigation toggle --}}
        <button
            class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Navigation links --}}
        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ml-auto align-items-md-center">

                {{-- Dashboard link --}}
                <li class="nav-item">

                    <a
                        class="nav-link app-nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}"
                        href="{{ route('tasks.index') }}"
                        @if (request()->routeIs('tasks.index'))
                            aria-current="page"
                        @endif
                    >
                        Dashboard
                    </a>

                </li>

                {{-- Create task link --}}
                <li class="nav-item ml-md-3 mt-2 mt-md-0">

                    <a
                        class="btn btn-primary app-create-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}"
                        href="{{ route('tasks.create') }}"
                        @if (request()->routeIs('tasks.create'))
                            aria-current="page"
                        @endif
                    >
                        <span aria-hidden="true">+</span>
                        Create Task
                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>
