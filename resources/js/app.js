import { createApp, h } from "vue";

const app = createApp({
    data() {
        return {
            message: "Hello from Vue 3 + Laravel!",
        };
    },

    render() {
        return h("h2", this.message);
    },
});

app.mount("#vue-app");
