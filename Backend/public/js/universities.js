/* =========================================================
   NEXTSTEP AI — UNIVERSITIES JS
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {

    const grid = document.getElementById("uniGrid");
    const count = document.getElementById("resultsCount");
    const searchInput = document.getElementById("uniSearchInput");
    const searchButton = document.getElementById("uniSearchBtn");
    const filterContainer = document.getElementById("uniFilterChips");
    const prevButton = document.getElementById("carouselPrev");
    const nextButton = document.getElementById("carouselNext");
    const dots = document.getElementById("carouselDots");

    if (!grid) return;

    let currentFilter = "all";
    let universities = [];
    let autoScroll;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;


    /* =====================================================
       QUICK VIEW MODAL
       ===================================================== */

    const modalOverlay = document.getElementById("uniModalOverlay");
    const modalClose = document.getElementById("uniModalClose");
    const modalImage = document.getElementById("uniModalImage");
    const modalLogoImg = document.getElementById("uniModalLogoImg");
    const modalLogoFallback = document.getElementById("uniModalLogoFallback");
    const modalName = document.getElementById("uniModalName");
    const modalLocation = document.getElementById("uniModalLocation");
    const modalStudents = document.getElementById("uniModalStudents");
    const modalMajors = document.getElementById("uniModalMajors");
    const modalFaculties = document.getElementById("uniModalFaculties");
    const modalDesc = document.getElementById("uniModalDesc");
    const modalMoreBtn = document.getElementById("uniModalMoreBtn");

    function formatModalCount(n) {
        if (n === null || n === undefined || n === "") return "—";
        n = Number(n);
        if (Number.isNaN(n)) return "—";
        if (n >= 1000) return Math.round(n / 1000) + "K+";
        return String(n);
    }

    function openUniModal(uni) {

        modalImage.alt = uni.name;
        modalImage.onerror = () => { modalImage.style.display = "none"; };
        if (uni.image) {
            modalImage.style.display = "block";
            modalImage.src = uni.image;
        } else {
            modalImage.style.display = "none";
            modalImage.removeAttribute("src");
        }

        modalLogoFallback.textContent = uni.name.charAt(0);
        modalLogoImg.style.display = "none";
        modalLogoFallback.style.display = "flex";
        modalLogoImg.onload = () => {
            modalLogoImg.style.display = "block";
            modalLogoFallback.style.display = "none";
        };
        modalLogoImg.onerror = () => {
            modalLogoImg.style.display = "none";
            modalLogoFallback.style.display = "flex";
        };
        modalLogoImg.removeAttribute("src");
        if (uni.logo_url) modalLogoImg.src = uni.logo_url;

        modalName.textContent = uni.name;
        modalLocation.textContent = uni.city;

        modalStudents.textContent = formatModalCount(uni.students_count);
        modalMajors.textContent = uni.majors_count || "—";
        modalFaculties.textContent = uni.faculties_count || "—";

        modalDesc.textContent =
            uni.description || "ما في نبذة متوفرة حالياً عن هاي الجامعة.";

        modalMoreBtn.href = `/universities/${uni.id}`;

        modalOverlay.classList.add("open");
        document.body.style.overflow = "hidden";
    }

    function closeUniModal() {
        modalOverlay.classList.remove("open");
        document.body.style.overflow = "";
    }

    modalClose.addEventListener("click", closeUniModal);

    modalOverlay.addEventListener("click", (event) => {
        if (event.target === modalOverlay) closeUniModal();
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") closeUniModal();
    });


    /* =====================================================
       READ CARDS FROM THE PAGE (data-* attributes)
       ===================================================== */

    universities = [...grid.querySelectorAll(".uni-card")].map(card => ({
        el: card,
        id: card.dataset.id,
        name: card.dataset.name || "",
        city: card.dataset.city || "غير محدد",
        type: card.dataset.type || "عام",
        image: card.dataset.cover,
        logo_url: card.dataset.logo,
        description: card.dataset.desc,
        students_count: card.dataset.students || null,
        majors_count: card.dataset.majors || null,
        faculties_count: card.dataset.faculties || null,
    }));


    /* =====================================================
       FILTER CHIPS
       ===================================================== */

    function buildFilterChips() {

        if (!filterContainer) return;

        const types = [...new Set(universities.map(u => u.type).filter(Boolean))];

        filterContainer.innerHTML = `
            <button class="filter-chip active" data-filter="all">الكل</button>
            ${types.map(t => `<button class="filter-chip" data-filter="${t}">${t}</button>`).join("")}
        `;

        filterContainer.querySelectorAll(".filter-chip").forEach(button => {
            button.addEventListener("click", () => {

                filterContainer
                    .querySelectorAll(".filter-chip")
                    .forEach(btn => btn.classList.remove("active"));

                button.classList.add("active");
                currentFilter = button.dataset.filter;
                applyFilters();
            });
        });
    }


    /* =====================================================
       RENDER
       ===================================================== */

    function renderUniversities(data) {
        const visible = new Set(data.map(u => u.id));
        universities.forEach(u => {
            u.el.style.display = visible.has(u.id) ? "" : "none";
        });
        if (count) count.textContent = data.length;
        updateDots();
    }

    universities.forEach(uni => {
        const card = uni.el;

        card.querySelector(".uni-quickview-btn")?.addEventListener("click", e => {
            e.stopPropagation();
            openUniModal(uni);
        });

        card.querySelector(".uni-card-btn")?.addEventListener("click", () => {
            window.location.href = `/universities/${uni.id}`;
        });

        card.querySelector(".uni-image")?.addEventListener("click", (e) => {
            if (e.target.closest(".uni-heart, .uni-quickview-btn")) return;
            window.location.href = `/universities/${uni.id}`;
        });
    });


    /* =====================================================
       FAVORITES (مرتبط بالباك)
       ===================================================== */

    grid.addEventListener("click", async (e) => {

        const heart = e.target.closest(".uni-heart");
        if (!heart) return;

        e.stopPropagation();

        if (heart.dataset.loading) return;
        heart.dataset.loading = "1";

        const id = heart.closest(".uni-card").dataset.id;

        try {
            const res = await fetch(`/student/universities/${id}/favorite`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrf,
                    "Accept": "application/json",
                },
            });

            if (res.status === 401 || res.status === 419) {
                window.location.href = "/login";
                return;
            }

            if (!res.ok) {
                console.error("Favorite failed", res.status);
                return;
            }

            const json = await res.json();
            heart.classList.toggle("active", json.favorited);
            heart.textContent = json.favorited ? "♥" : "♡";

        } catch (err) {
            console.error(err);
        } finally {
            delete heart.dataset.loading;
        }
    });


    /* =====================================================
       SEARCH & FILTER
       ===================================================== */

    function applyFilters() {

        const search = searchInput.value.trim().toLowerCase();

        const filtered = universities.filter(uni => {

            const filterMatch =
                currentFilter === "all" || uni.type === currentFilter;

            const searchMatch =
                !search ||
                uni.name.toLowerCase().includes(search) ||
                uni.city.toLowerCase().includes(search);

            return filterMatch && searchMatch;
        });

        renderUniversities(filtered);
    }

    searchButton.addEventListener("click", applyFilters);

    searchInput.addEventListener("input", () => {
        clearTimeout(searchInput.searchTimer);
        searchInput.searchTimer = setTimeout(applyFilters, 250);
    });

    searchInput.addEventListener("keydown", event => {
        if (event.key === "Enter") applyFilters();
    });


    /* =====================================================
       CAROUSEL
       ===================================================== */

    function getScrollAmount() {
        const firstCard = grid.querySelector(".uni-card");
        if (!firstCard) return 300;
        return firstCard.offsetWidth + 16;
    }

    nextButton?.addEventListener("click", () => {
        grid.scrollBy({ left: -getScrollAmount(), behavior: "smooth" });
    });

    prevButton?.addEventListener("click", () => {
        grid.scrollBy({ left: getScrollAmount(), behavior: "smooth" });
    });


    /* =====================================================
       DOTS
       ===================================================== */

    function getVisibleCards() {
        const width = window.innerWidth;
        if (width <= 600) return 1;
        if (width <= 850) return 2;
        if (width <= 1100) return 3;
        return 4;
    }

    function updateDots() {

        if (!dots) return;
        dots.innerHTML = "";

        const cards = [...grid.querySelectorAll(".uni-card")]
            .filter(c => c.style.display !== "none");

        if (!cards.length) return;

        const amount = Math.max(1, Math.ceil(cards.length / getVisibleCards()));

        for (let i = 0; i < amount; i++) {

            const dot = document.createElement("span");
            dot.className = "carousel-dot";
            if (i === 0) dot.classList.add("active");

            dot.addEventListener("click", () => {
                grid.scrollTo({
                    left: -(i * getScrollAmount() * getVisibleCards()),
                    behavior: "smooth",
                });
            });

            dots.appendChild(dot);
        }
    }


    /* =====================================================
       FAQ
       ===================================================== */

    document.querySelectorAll(".faq-question").forEach(button => {

        button.addEventListener("click", () => {

            const item = button.closest(".faq-item");
            const answer = item.querySelector(".faq-answer");

            document.querySelectorAll(".faq-item.active").forEach(openItem => {
                if (openItem !== item) {
                    openItem.classList.remove("active");
                    openItem.querySelector(".faq-answer").style.maxHeight = null;
                }
            });

            item.classList.toggle("active");

            answer.style.maxHeight = item.classList.contains("active")
                ? answer.scrollHeight + "px"
                : null;
        });
    });


    /* =====================================================
       FILTER ARROWS
       ===================================================== */

    document.getElementById("filterPrev")?.addEventListener("click", () => {
        filterContainer.scrollBy({ left: 220, behavior: "smooth" });
    });

    document.getElementById("filterNext")?.addEventListener("click", () => {
        filterContainer.scrollBy({ left: -220, behavior: "smooth" });
    });


    /* =====================================================
       AUTO CAROUSEL
       ===================================================== */

    function startAutoScroll() {
        stopAutoScroll();
        autoScroll = setInterval(() => {
            const max = grid.scrollWidth - grid.clientWidth;

            if (Math.abs(grid.scrollLeft) >= max - 10) {
                grid.scrollTo({ left: 0, behavior: "smooth" });
            } else {
                grid.scrollBy({ left: -getScrollAmount(), behavior: "smooth" });
            }
        }, 4500);
    }

    function stopAutoScroll() {
        clearInterval(autoScroll);
    }

    grid.addEventListener("mouseenter", stopAutoScroll);
    grid.addEventListener("mouseleave", startAutoScroll);


    /* =====================================================
       INITIALIZE
       ===================================================== */

    buildFilterChips();
    renderUniversities(universities);
    startAutoScroll();

    window.addEventListener("resize", updateDots);

});
