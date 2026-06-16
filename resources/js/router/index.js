import { createRouter, createWebHistory } from "vue-router";

// import postIndex from "../components/posts/index.vue";

const routes = [
    {
        path: "/",
        name: "home",
        component: () => import("../views/home-page.vue"),
    },
    {
        path: "/login",
        name: "login",
        component: () =>
            import(/* webpackChunkName: "about" */ "../views/login-page.vue"),
    },
    {
        path: "/kepalalab",
        name: "kepalalab",
        component: () =>
            import(/* webpackChunkName: "about" */ "../views/kepala-lab.vue"),
    },
    {
        path: "/visimisi",
        name: "visimisi",
        component: () =>
            import(/* webpackChunkName: "about" */ "../views/visi-misi.vue"),
    },
    {
        path: "/listdosen",
        name: "listdosen",
        component: () =>
            import(/* webpackChunkName: "about" */ "../views/list-dosen.vue"),
    },
    {
        path: "/roadmaplab",
        name: "roadmaplab",
        component: () =>
            import(/* webpackChunkName: "about" */ "../views/roadmap-lab.vue"),
    },
    {
        path: "/detaildosen",
        name: "detaildosen",
        component: () =>
            import(/* webpackChunkName: "about" */ "../views/detail-dosen.vue"),
    },
    {
        path: "/credential",
        name: "credential",
        component: () =>
            import(
                /* webpackChunkName: "about" */ "../views/credential-info.vue"
            ),
    },
    {
        path: "/publikasi",
        name: "publikasi",
        component: () =>
            import(
                /* webpackChunkName: "about" */ "../views/penelitian-publikasi.vue"
            ),
    },
    {
        path: "/buku",
        name: "buku",
        component: () =>
            import(/* webpackChunkName: "about" */ "../views/buku-info.vue"),
    },
    {
        path: "/roadmapdosen",
        name: "roadmapdosen",
        component: () =>
            import(
                /* webpackChunkName: "about" */ "../views/roadmap-dosen.vue"
            ),
    },
    {
        path: "/jadwallab",
        name: "jadwallab",
        component: () =>
            import(/* webpackChunkName: "about" */ "../views/jadwal-lab.vue"),
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
