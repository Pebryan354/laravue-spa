<template>
    <div>
        <h1>{{ title }}</h1>
        <p>Users: {{ stats.users }}</p>
        <p>Sales: {{ stats.sales }}</p>
        <p>Profit: {{ stats.profit }}</p>
    </div>
</template>

<script>
export default {
    data() {
        return { title: "Dashboard", stats: {} };
    },
    mounted() {
        this.$axios.get("/dashboard").then((res) => {
            this.title = res.data.title;
            this.stats = res.data.stats;
        });
    },
};
</script>
