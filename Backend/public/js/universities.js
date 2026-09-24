/* =========================================================
   NEXTSTEP AI — UNIVERSITIES JS (Connected to real API)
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

    let currentFilter = "all";
    let universities = [];
    let currentData = [];

    const API_BASE = window.API_BASE_URL || "/api";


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
    const modalDeanships = document.getElementById("uniModalDeanships");
    const modalDesc = document.getElementById("uniModalDesc");
    const modalMoreBtn = document.getElementById("uniModalMoreBtn");

    function formatModalCount(n) {
        if (n === null || n === undefined) return "—";
        if (n >= 1000) return Math.round(n / 1000) + "K+";
        return String(n);
    }

    function openUniModal(uni) {

        modalImage.src = uni.image;
        modalImage.alt = uni.name;

        modalLogoFallback.textContent = uni.logo;
        modalLogoImg.style.display = "none";
        modalLogoFallback.style.display = "flex";

        if (uni.logo && uni.logo.startsWith('http')) {
            modalLogoImg.onload = () => {
                modalLogoImg.style.display = "block";
                modalLogoFallback.style.display = "none";
            };
            modalLogoImg.onerror = () => {
                modalLogoImg.style.display = "none";
                modalLogoFallback.style.display = "flex";
            };
            modalLogoImg.src = uni.logo;
        }

        modalName.textContent = uni.name;
        modalLocation.textContent = uni.city;

        modalStudents.textContent = formatModalCount(uni.students_count);
        modalMajors.textContent = uni.majors_count ?? "—";
        modalDeanships.textContent = uni.deanships_count ?? "—";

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
       FETCH REAL DATA FROM API
       ===================================================== */

    async function loadUniversities() {

        grid.innerHTML = `<div class="loading-state">جاري تحميل الجامعات...</div>`;

        try {
            const res = await fetch(`${API_BASE}/universities`, {
                headers: { 'Accept': 'application/json' }
            });
            const result = await res.json();

            if (!res.ok || result.status !== 'success') {
                throw new Error('fetch failed');
            }

            universities = result.data.map(uni => ({
                id: uni.id,
                name: uni.name,
                city: uni.location || 'غير محدد',
                type: uni.sector || 'عام',
                image: uni.cover_image || 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=900&q=80',
                logo: uni.logo || uni.name.charAt(0),
                description: uni.description || 'ما في نبذة متوفرة حالياً عن هاي الجامعة.',
                students_count: uni.students_count,
                majors_count: uni.majors_count,
                deanships_count: uni.deanships_count ?? null
            }));

            buildFilterChips();
            renderUniversities(universities);

        } catch (err) {
            grid.innerHTML = `
                <div class="empty-state">
                    <div>⚠</div>
                    <h3>تعذّر تحميل الجامعات</h3>
                    <p>حاولي تحديث الصفحة بعد قليل.</p>
                </div>
            `;
            count.textContent = "0";
        }
    }


    /* =====================================================
       BUILD FILTER CHIPS DYNAMICALLY
       ===================================================== */

    function buildFilterChips() {

        const types = [...new Set(universities.map(u => u.type).filter(Boolean))];

        filterContainer.innerHTML = `
            <button class="filter-chip active" data-filter="all">الكل</button>
            ${types.map(t => `<button class="filter-chip" data-filter="${t}">${t}</button>`).join('')}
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

        currentData = data;

        grid.innerHTML = "";

        count.textContent = data.length;


        if (!data.length) {

            grid.innerHTML = `
                <div class="empty-state">
                    <div>⌕</div>
                    <h3>ما لقينا جامعة بهذا الاسم</h3>
                    <p>جربي البحث باسم مختلف.</p>
                </div>
            `;

            dots.innerHTML = "";

            return;
        }


        data.forEach((uni, index) => {

            const card = document.createElement("article");

            card.className = "uni-card";

            card.style.animationDelay = `${index * 70}ms`;


            card.innerHTML = `

                <div class="uni-image">

                    <img
                        class="uni-card-cover"
                        src="${uni.image}"
                        alt="${uni.name}"
                        loading="lazy">

                    <button
                        class="uni-heart"
                        type="button"
                        aria-label="إضافة للمفضلة">
                        ♡
                    </button>

                    <button
                        class="uni-quickview-btn"
                        type="button"
                        aria-label="نظرة سريعة على ${uni.name}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        نظرة سريعة
                    </button>

                </div>


                <div class="uni-logo">
                    ${uni.logo && uni.logo.startsWith('http')
                        ? `<img class="uni-logo-img" src="${uni.logo}" alt="">`
                        : `<span class="uni-logo-fallback">${uni.logo}</span>`
                    }
                </div>


                <div class="uni-card-body">

                    <h3>${uni.name}</h3>

                    <span class="uni-location">
                        ${uni.city}
                    </span>

                    <button
                        class="uni-card-btn"
                        type="button">
                        عرض الجامعة ←
                    </button>

                </div>
            `;


            const heart = card.querySelector(".uni-heart");

            heart.addEventListener("click", (event) => {
                event.stopPropagation();
                heart.classList.toggle("liked");
                heart.textContent = heart.classList.contains("liked") ? "♥" : "♡";
            });


            const quickViewBtn = card.querySelector(".uni-quickview-btn");

            quickViewBtn.addEventListener("click", (event) => {
                event.stopPropagation();
                openUniModal(uni);
            });


            const detailsButton = card.querySelector(".uni-card-btn");

            detailsButton.addEventListener("click", () => {
                window.location.href = `/universities/${uni.id}`;
            });


            const imageBox = card.querySelector(".uni-image");

            imageBox.addEventListener("click", () => {
                window.location.href = `/universities/${uni.id}`;
            });


            grid.appendChild(card);

        });


        updateDots();
    }


    /* =====================================================
       SEARCH & FILTER
       ===================================================== */

    function applyFilters() {

        const search = searchInput.value.trim().toLowerCase();

        let filtered = universities.filter(uni => {

            const filterMatch =
                currentFilter === "all" ||
                uni.type === currentFilter;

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

        const gap = 16;

        return firstCard.offsetWidth + gap;
    }


    nextButton.addEventListener("click", () => {
        grid.scrollBy({ left: -getScrollAmount(), behavior: "smooth" });
    });


    prevButton.addEventListener("click", () => {
        grid.scrollBy({ left: getScrollAmount(), behavior: "smooth" });
    });


    /* =====================================================
       DOTS
       ===================================================== */

    function updateDots() {

        dots.innerHTML = "";

        const cards = grid.querySelectorAll(".uni-card");

        if (!cards.length) return;


        const amount = Math.max(
            1,
            Math.ceil(cards.length / getVisibleCards())
        );


        for (let i = 0; i < amount; i++) {

            const dot = document.createElement("span");

            dot.className = "carousel-dot";

            if (i === 0) dot.classList.add("active");

            dot.addEventListener("click", () => {
                grid.scrollTo({
                    left: i * getScrollAmount() * getVisibleCards(),
                    behavior: "smooth"
                });
            });

            dots.appendChild(dot);
        }
    }


    function getVisibleCards() {

        const width = window.innerWidth;

        if (width <= 600) return 1;
        if (width <= 850) return 2;
        if (width <= 1100) return 3;

        return 4;
    }


    grid.addEventListener("scroll", () => {

        const max = grid.scrollWidth - grid.clientWidth;

        if (max <= 0) return;

        const progress = Math.abs(grid.scrollLeft) / max;

        const dotCount = dots.children.length;

        const activeIndex = Math.min(
            dotCount - 1,
            Math.round(progress * (dotCount - 1))
        );


        [...dots.children].forEach((dot, index) => {
            dot.classList.toggle("active", index === activeIndex);
        });
    });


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


            if (item.classList.contains("active")) {
                answer.style.maxHeight = answer.scrollHeight + "px";
            } else {
                answer.style.maxHeight = null;
            }
        });
    });


    /* =====================================================
       FILTER ARROWS
       ===================================================== */

    document.getElementById("filterPrev").addEventListener("click", () => {
        filterContainer.scrollBy({ left: 220, behavior: "smooth" });
    });


    document.getElementById("filterNext").addEventListener("click", () => {
        filterContainer.scrollBy({ left: -220, behavior: "smooth" });
    });


    /* =====================================================
       AUTO CAROUSEL
       ===================================================== */

    let autoScroll;

    function startAutoScroll() {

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

    loadUniversities().then(() => {
        startAutoScroll();
    });


    window.addEventListener("resize", () => updateDots());

});
