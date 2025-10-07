import { createApp } from "vue";
import router from "./router";
import axios from "axios";

import App from "./App.vue";

const app = createApp(App);

// global axios setup
app.config.globalProperties.$axios = axios.create({
    baseURL: "/api",
});

app.use(router);
app.mount("#app");
