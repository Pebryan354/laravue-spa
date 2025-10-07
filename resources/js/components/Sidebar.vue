<template>
    <aside
        id="layout-menu"
        class="layout-menu menu-vertical menu bg-menu-theme"
    >
        <div class="app-brand demo">
            <a href="javascript:void(0);" class="app-brand-link">
                <span class="app-brand-logo demo">
                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTGq8ttxNtQXQ6QzSjv8-14bGsf4KvJmoKs_ngNsZA9owFH5Z9_-55aypqYs1Njs_JmC6NPq0RKf1OTOSzJHz-R7nHUh77mn_XqPBpzSg"
                        width="26px"
                        loading="lazy"
                    />
                </span>
                <span class="app-brand-text demo fw-bold ms-2"
                    >Frest Admin</span
                >
            </a>
            <a
                href="javascript:void(0);"
                class="layout-menu-toggle menu-link text-large ms-auto"
                @click.prevent="toggleSidebar"
            >
                <i
                    class="bx menu-toggle-icon d-none d-xl-block fs-4 align-middle"
                ></i>
                <i class="bx bx-x d-block d-xl-none bx-sm align-middle"></i>
            </a>
        </div>
        <div class="menu-divider mt-0"></div>
        <div class="menu-inner-shadow"></div>
        <ul class="menu-inner py-1" style="overflow: hidden">
            <!-- Page -->
            <li
                v-for="item in menuItems"
                :key="item.path"
                class="menu-item"
                :class="{ active: $route.path === item.path }"
            >
                <router-link :to="item.path" class="menu-link">
                    <i :class="['menu-icon', 'tf-icons', item.icon]"></i>
                    <div>{{ item.title }}</div>
                </router-link>
            </li>
        </ul>
    </aside>
</template>

<script>
export default {
    name: "Sidebar",
    data() {
        return {
            menuItems: [
                {
                    title: "Dashboard",
                    icon: "bx bx-home-circle",
                    path: "/dashboard",
                },
                {
                    title: "User",
                    icon: "bx bx-user",
                    path: "/user",
                },
            ],
        };
    },
    methods: {
        toggleSidebar() {
            const root = document.documentElement; // <html>
            const collapsed = root.classList.toggle("layout-menu-collapsed");
            localStorage.setItem("menuCollapsed", collapsed ? "true" : "false");

            // Jalankan ulang bind event internal agar hover-delay aktif
            if (window.Menu && typeof window.Menu._bindLayout === "function") {
                setTimeout(() => window.Menu._bindLayout(), 10);
            }
        },
    },
    mounted() {
        // restore state agar konsisten saat reload
        const collapsed = localStorage.getItem("menuCollapsed") === "true";
        document.documentElement.classList.toggle(
            "layout-menu-collapsed",
            collapsed
        );
    },
};
</script>
