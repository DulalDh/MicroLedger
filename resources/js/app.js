import { createApp, h } from "vue";
import MemberTable from "./components/members/MemberTable.vue";

createApp({
    render() {
        return h(MemberTable);
    },
}).mount("#vue-app");
