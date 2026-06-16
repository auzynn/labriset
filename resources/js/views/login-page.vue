<template>
    <div id="login-page" class="flex-h">
        <div class="login-container flex-v center">
            <div class="login-title">
                <h1>Login</h1>
            </div>
            <div class="login-form">
                <div class="mb-30">
                    <input
                        type="email"
                        class="form-ctrl input-solid login-input"
                        name="email"
                        placeholder="Email"
                    />
                </div>
                <div class="mb-30">
                    <input
                        type="password"
                        class="form-ctrl input-solid login-input"
                        name="password"
                        placeholder="Password"
                    />
                </div>
                <div class="mt-50">
                    <!-- <a href="#" class="btn btn-navy-solid btn-login">Masuk</a> -->
                    <router-link to="/" class="btn btn-navy-solid btn-login"
                        >Masuk</router-link
                    >
                </div>
            </div>
            <div class="login-unsil">
                <div>
                    <p align="center">Atau login dengan</p>
                </div>
                <div class="flex-h center" style="margin-top: 15px">
                    <!-- <a href="#" class="btn btn-log-unsil btn-navy-border"></i>UNSIL Mail</a> -->
                    <img
                        src="../../css/assets/google.png"
                        style="width: 20px; height: 20px; margin-right: 5px"
                    />
                    <a
                        href="http://localhost:8000/auth/google"
                        v-on:click="loginUnsil"
                    >
                        UNSIL Mail
                    </a>
                </div>
            </div>
        </div>
        <div class="jumbotron-login">
            <!--      <article>-->
            <!--        <h1>Sistem Informasi Lab Riset<br>KK JKF</h1>-->
            <!--      </article>-->
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    name: "LoginPage",
    methods: {
        loginFunction: function () {
            axios
                .get("http://localhost:8000/auth/google", this.data, {
                    headers: { "Access-Control-Allow-Origin": "*" },
                })
                .then((response) => (this.contents = response));
            console.log(this.contents);
        },
        loginUnsil: function () {
            axios.get("/auth/google");
        },
    },
};
</script>

<style>
@import "../../css/assets/style/style.css";
</style>
