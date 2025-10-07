<template>
    <nav
        class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme"
        id="layout-navbar"
    >
        <div class="container-fluid">
            <div class="navbar-nav align-items-center">
                <a
                    class="nav-link style-switcher-toggle hide-arrow"
                    href="javascript:void(0);"
                >
                    <i class="bx bx-sm"></i>
                </a>
            </div>
            <div
                class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none"
            >
                <a
                    class="nav-item nav-link px-0 me-xl-4"
                    href="javascript:void(0)"
                >
                    <i class="bx bx-menu bx-sm text-white"></i>
                </a>
            </div>
            <div
                class="navbar-nav-right d-flex align-items-center"
                id="navbar-collapse"
            >
                <ul
                    class="navbar-nav flex-row align-items-center ms-auto"
                    style="gap: 10px"
                >
                    <li class="nav-item navbar-dropdown dropdown-user dropdown">
                        <a
                            class="nav-link dropdown-toggle hide-arrow"
                            href="javascript:void(0);"
                            data-bs-toggle="dropdown"
                        >
                            <div class="avatar avatar-online">
                                <img
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTGq8ttxNtQXQ6QzSjv8-14bGsf4KvJmoKs_ngNsZA9owFH5Z9_-55aypqYs1Njs_JmC6NPq0RKf1OTOSzJHz-R7nHUh77mn_XqPBpzSg"
                                    alt="profile"
                                    loading="lazy"
                                    class="rounded-circle"
                                />
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar avatar-online">
                                                <img
                                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTGq8ttxNtQXQ6QzSjv8-14bGsf4KvJmoKs_ngNsZA9owFH5Z9_-55aypqYs1Njs_JmC6NPq0RKf1OTOSzJHz-R7nHUh77mn_XqPBpzSg"
                                                    alt="profile"
                                                    loading="lazy"
                                                    class="rounded-circle"
                                                />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <span
                                                class="fw-semibold d-block lh-1"
                                            >
                                                Pebryan Ibrahim
                                            </span>
                                            <small> Superuser </small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="bx bx-lock-alt me-2"></i>
                                    <span class="align-middle"
                                        >Ubah Password</span
                                    >
                                </a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="bx bx-power-off me-2"></i>
                                    <span class="align-middle">Log Out</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</template>

<script>
export default {
    name: "Navbar",
};
</script>
