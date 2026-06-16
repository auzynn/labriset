<template>
    <main>
        <!-- ---------- JUMBOTRON ---------- -->
        <JumbotronDefault></JumbotronDefault>
        <!-- ---------- JUMBOTRON END ---------- -->

        <!-- ---------- ROADMAP ---------- -->
        <div id="profil" class="main-container">
            <div class="flex-h">
                <article class="lp-roadmap mr-50">
                    <h1>Roadmap Lab Riset<br />Informatika</h1>
                    <p class="mt-30" style="text-align: justify">
                        Laboratorium Riset Informatika Universitas Siliwangi memiliki peta jalan (roadmap) penelitian yang terarah guna mendorong inovasi di bidang kecerdasan buatan (Artificial Intelligence), rekayasa perangkat lunak (Software Engineering), jaringan komputer (Computer Network), dan pengolahan data. Peta jalan ini memandu mahasiswa dan dosen dalam menghasilkan penelitian dan publikasi ilmiah yang relevan serta berdampak luas.
                    </p>

                    <div class="mt-50">
                        <router-link
                            to="/roadmaplab"
                            class="btn btn-width-80 btn-yellow-border"
                            style="color: #ffb057; font-weight: bold"
                            >Lihat</router-link
                        >
                        <!--            <a href="../views/roadmap-lab.vue" class="btn btn-width-80 btn-yellow-border" style="color: #FFB057; font-weight: bold">Lihat</a>-->
                    </div>
                </article>

                <div class="lp-roadmap ml-50">
                    <div class="roadmap-img">
                        <img src="../../css/assets/roadmap-lab.png" alt="Roadmap Lab Riset" style="width: 100%; height: 100%; object-fit: cover;" />
                    </div>
                </div>
            </div>
        </div>
        <!-- ---------- ROADMAP END ---------- -->

        <!-- ---------- DENAH ---------- -->
        <div id="lokasi" class="main-container bg-grey">
            <div class="flex-h center">
                <h2 class="border-b btn-width-80">Lokasi</h2>
            </div>
            <div class="map-container mt-30">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d951.8263783580411!2d108.25254536533353!3d-7.378811445027299!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f5770f1c271e9%3A0x4e682e6a88efcf81!2sLaboratorium%20Informatika!5e0!3m2!1sid!2sid!4v1727598388740!5m2!1sid!2sid"
                    width="1310"
                    height="500"
                    style="border: 0"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
        <!-- ---------- DENAH END ---------- -->

        <!-- ---------- PARTNER ---------- -->
        <PartnerComponent></PartnerComponent>
        <!-- ---------- PARTNER END ---------- -->
        <FooterComponent></FooterComponent>
    </main>
</template>

<script>
// @ is an alias to /src
import JumbotronDefault from "@/components/jumbotron-default.vue";
import PartnerComponent from "@/components/partner.vue";
import FooterComponent from "@/components/footer-component.vue";

export default {
    name: "HomePage",
    components: {
        JumbotronDefault,
        PartnerComponent,
        FooterComponent,
    },
};
</script>
