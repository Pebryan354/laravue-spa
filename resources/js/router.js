import { createRouter, createWebHistory } from "vue-router";
import Dashboard from "./pages/Dashboard.vue";
import User from "./pages/User.vue";

const routes = [
    { path: "/", name: "dashboard", component: Dashboard },
    {
        path: "/dashboard",
        component: Dashboard,
    },
    {
        path: "/user",
        component: User,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
