        <div class="main-header">
            <div class="logo-header" data-background-color="blue2">
                <a href="#" class="logo">
                    <img src="{{ asset('assets/img/logo.svg') }}" alt="navbar brand" class="navbar-brand">
                </a>
                <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse"
                        data-target="collapse"
                        aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"><i class="icon-menu"></i></span>
                </button>
                <button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
                <div class="nav-toggle">
                    <button class="btn btn-toggle sidenav-overlay-toggler"><i class="icon-menu"></i></button>
                </div>
            </div>
            <nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
                <div class="container-fluid">
                    <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                        <li class="nav-item dropdown hidden-caret">
                            <a class="nav-link dropdown-toggle" href="#" id="messageDropdown"
                               role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-envelope"></i>
                            </a>

                        </li>
                        <li class="nav-item dropdown hidden-caret">
                            <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#"
                               aria-expanded="false">
                                <div class="avatar-sm">
                                    <img src="{{ asset('assets/img/profile.jpg') }}" alt="..."
                                         class="avatar-img rounded-circle">
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-user animated fadeIn">
                                <div class="dropdown-user-scroll scrollbar-outer">
                                    <li>
                                        <div class="user-box">
                                            <div class="avatar-lg">
                                                <img src="{{ asset('assets/img/profile.jpg') }}" alt="image profile"
                                                     class="avatar-img rounded">
                                            </div>
                                            <div class="u-text">
                                                <h4>Hizrian</h4>
                                                <p class="text-muted">hello@example.com</p>
                                                <a href="profile.html" class="btn btn-xs btn-secondary btn-sm">View
                                                    Profile</a>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#">Logout</a>
                                    </li>
                                </div>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <div
            class="sidebar sidebar-style-2 fixed top-0 left-0 h-screen w-64 bg-gradient-to-b from-indigo-900 to-black text-white shadow-lg">
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <ul class="nav nav-primary space-y-2 py-4">
                        <!-- Menu Home -->
                        <li class="nav-item" id="mnhome">
                            <a href="{{ url('/') }}"
                               class="flex items-center gap-3 px-6 py-3 rounded-lg hover:bg-indigo-800 transition-all duration-200">
                                <i class="icon-layers text-xl"></i>
                                <p class="font-medium text-lg">Beranda</p>
                            </a>
                        </li>

                        <!-- Menu Hari Kelahiran -->
                        <li class="nav-item" id="mnform">
                            <a href="{{ url('/pasaran') }}"
                               class="flex items-center gap-3 px-6 py-3 rounded-lg hover:bg-indigo-800 transition-all duration-200">
                                <i class="icon-note text-xl"></i>
                                <p class="font-medium text-lg">Hari Kelahiran</p>
                            </a>
                        </li>

                        <!-- Menu Zodiak -->
                        <li class="nav-item" id="mnzodiak-calculator">
                             <a href="{{ url('/zodiak') }}"
                               class="flex items-center gap-3 px-6 py-3 rounded-lg hover:bg-indigo-800 transition-all duration-200">
                                <i class="fas fa-star text-xl"></i>
                                <p class="font-medium text-lg">Zodiak</p>
                            </a>
                        </li>

                        <!-- Menu Array Online -->
                        <li class="nav-item" id="mndata">
                            <a href="{{ url('/arron') }}"
                               class="flex items-center gap-3 px-6 py-3 rounded-lg hover:bg-indigo-800 transition-all duration-200">
                                <i class="icon-book-open text-xl"></i>
                                <p class="font-medium text-lg">Array Online</p>
                            </a>
                        </li>

                        <!-- Menu Buku -->
                        <li class="nav-item" id="mnbuku">
                            <a href="{{ url('/buku') }}"
                               class="flex items-center gap-3 px-6 py-3 rounded-lg hover:bg-indigo-800 transition-all duration-200">
                                <i class="icon-notebook"></i>
                                <p class="font-medium text-lg">Buku</p>
                            </a>
                        </li>

                        <!-- Menu Tentang -->
                        <li class="nav-item" id="mnabout">
                            <a href="{{ url('/about') }}"
                               class="flex items-center gap-3 px-6 py-3 rounded-lg hover:bg-indigo-800 transition-all duration-200">
                                <i class="icon-tag text-xl"></i>
                                <p class="font-medium text-lg">Tentang</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>




