<template>
    <sidebar />
    <div class="layout-page">
        <navbar />
        <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
                <router-view />
            </div>
            <footer class="content-footer footer bg-footer-theme">
                <div
                    class="container-fluid d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column"
                >
                    <div class="mb-2 mb-md-0">
                        © 2025 , made with ❤️ by
                        <a
                            href="#"
                            target="_blank"
                            class="footer-link fw-semibold"
                            >Pebryan Ibrahim</a
                        >
                    </div>
                </div>
            </footer>
        </div>
    </div>
</template>

<script>
import Navbar from "./components/Navbar.vue";
import Sidebar from "./components/Sidebar.vue";

export default {
    name: "App",
    components: {
        Navbar,
        Sidebar,
    },
};
</script>
