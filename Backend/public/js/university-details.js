/* ============================================================
   UNIVERSITY DETAILS — API VERSION
   الهيكل:
   الجامعة → الكليات → العمادات → التخصصات
   + العمادات العامة
   ============================================================ */

const USE_MOCK_DATA = false;

/*
 * الـHTML عندك يعرّف:
 * window.UNIVERSITY_API_URL = "{{ url('/api/universities') }}"
 */
const API_BASE_URL =
    window.UNIVERSITY_API_URL
        ? window.UNIVERSITY_API_URL.replace(/\/$/, '')
        : '/api';


/* ============================================================
   متغيرات البيانات الحالية
   ============================================================ */

let currentUniversity = null;
let currentUniColleges = [];
let currentUniDeanships = [];
let currentUniMajors = [];

let currentGeneralDeanships = [];


/* ============================================================
   جلب رقم الجامعة من الرابط
   ============================================================ */

function getUniversityIdFromUrl() {

    const params = new URLSearchParams(window.location.search);

    return params.get('id');
}


/* ============================================================
   تحميل بيانات الجامعة من Laravel API
   ============================================================ */

async function loadUniversityDetails() {

    const id = getUniversityIdFromUrl();

    if (!id) {

        console.error('❌ لم يتم العثور على ID الجامعة في الرابط');

        showUniversityError('لم يتم تحديد الجامعة');

        return;
    }


    try {

        console.log('🔄 جاري تحميل الجامعة:', id);

        const response = await fetch(
            `${API_BASE_URL}/${encodeURIComponent(id)}`,
            {
                method: 'GET',

                headers: {
                    'Accept': 'application/json'
                }
            }
        );


        const result = await response.json();


        console.log('📡 University API Response:', result);


        if (!response.ok) {

            throw new Error(
                result.message ||
                `حدث خطأ في الاتصال (${response.status})`
            );
        }


        if (result.status !== 'success') {

            throw new Error(
                result.message ||
                'فشل في جلب بيانات الجامعة'
            );
        }


        const university = result.data;


        if (!university) {

            throw new Error(
                'لم يتم العثور على بيانات الجامعة'
            );
        }


        /*
         * حفظ البيانات
         */
        currentUniversity = university;


        /*
         * الكليات الحقيقية
         */
        currentUniColleges =
            Array.isArray(university.faculties)
                ? university.faculties
                : [];


        /*
         * كل العمادات
         */
        currentUniDeanships =
            Array.isArray(university.deanships)
                ? university.deanships
                : [];


        /*
         * العمادات العامة فقط
         */
        currentGeneralDeanships =
            Array.isArray(university.general_deanships)
                ? university.general_deanships
                : currentUniDeanships.filter(
                    deanship => deanship.faculty_id == null
                );


        /*
         * جميع التخصصات
         */
        currentUniMajors =
            Array.isArray(university.majors)
                ? university.majors
                : collectAllMajors(university);


        console.log('🏫 الجامعة:', university);

        console.log(
            '🎓 الكليات:',
            currentUniColleges
        );

        console.log(
            '🏛️ العمادات:',
            currentUniDeanships
        );

        console.log(
            '📚 التخصصات:',
            currentUniMajors
        );


        /*
         * عرض بيانات الجامعة
         */
        renderUniversityDetails(
            university,
            id
        );


    } catch (error) {

        console.error(
            '❌ University API Error:',
            error
        );

        showUniversityError(
            error.message ||
            'تعذر تحميل بيانات الجامعة'
        );
    }
}


/* ============================================================
   جمع التخصصات من الكليات والعمادات
   في حال API لم يرجع university.majors
   ============================================================ */

function collectAllMajors(university) {

    const majors = [];


    /*
     * من الكليات
     */
    if (Array.isArray(university.faculties)) {

        university.faculties.forEach(faculty => {

            /*
             * تخصصات مرتبطة بالكلية مباشرة
             */
            if (Array.isArray(faculty.majors)) {

                majors.push(
                    ...faculty.majors
                );
            }


            /*
             * تخصصات العمادات
             */
            if (Array.isArray(faculty.deanships)) {

                faculty.deanships.forEach(deanship => {

                    if (
                        Array.isArray(
                            deanship.majors
                        )
                    ) {

                        majors.push(
                            ...deanship.majors
                        );
                    }

                });
            }

        });
    }


    /*
     * العمادات العامة
     */
    if (
        Array.isArray(
            university.general_deanships
        )
    ) {

        university.general_deanships.forEach(
            deanship => {

                if (
                    Array.isArray(
                        deanship.majors
                    )
                ) {

                    majors.push(
                        ...deanship.majors
                    );
                }

            }
        );
    }


    /*
     * إزالة التكرار
     */
    const unique = new Map();


    majors.forEach(major => {

        if (major && major.id != null) {

            unique.set(
                String(major.id),
                major
            );
        }

    });


    return Array.from(
        unique.values()
    );
}


/* ============================================================
   عرض بيانات الجامعة
   ============================================================ */

function renderUniversityDetails(
    university,
    id
) {

    /*
     * الاسم
     */
    const nameEl =
        document.getElementById('uniName');

    if (nameEl) {

        nameEl.textContent =
            university.name || '—';
    }


    /*
     * الوصف
     */
    const descriptionEl =
        document.getElementById('uniDescription');

    if (descriptionEl) {

        descriptionEl.textContent =
            university.description ||
            'لا يوجد وصف متوفر للجامعة.';
    }


    /*
     * الموقع
     */
    const locationEl =
        document.getElementById('uniLocation');

    if (locationEl) {

        locationEl.textContent =
            university.location || '—';
    }


    /*
     * الشعار
     */
    const logoEl =
        document.getElementById('uniLogo');

    if (
        logoEl &&
        university.logo
    ) {

        logoEl.src =
            university.logo;

        logoEl.alt =
            university.name || 'شعار الجامعة';
    }


    /*
     * صورة الغلاف
     */
    const coverEl =
        document.getElementById('uniCover');

    if (
        coverEl &&
        university.cover_image
    ) {

        coverEl.src =
            university.cover_image;
    }


    /*
     * عدد الكليات
     */
    const facultiesCountEl =
        document.getElementById(
            'facultiesCount'
        );

    if (facultiesCountEl) {

        facultiesCountEl.textContent =
            currentUniColleges.length;
    }


    /*
     * عدد العمادات
     */
    const deanshipsCountEl =
        document.getElementById(
            'deanshipsCount'
        );

    if (deanshipsCountEl) {

        deanshipsCountEl.textContent =
            currentUniDeanships.length;
    }


    /*
     * عدد التخصصات
     */
    const majorsCountEl =
        document.getElementById(
            'majorsCount'
        );

    if (majorsCountEl) {

        majorsCountEl.textContent =
            currentUniMajors.length;
    }


    /*
     * عرض الكليات
     */
    renderFaculties();


    /*
     * عرض العمادات العامة
     */
    renderGeneralDeanships();


    /*
     * عرض جميع التخصصات
     */
    renderAllMajors();
}


/* ============================================================
   عرض الكليات
   ============================================================ */

function renderFaculties() {

    const grid =
        document.getElementById(
            'collegesGrid'
        );

    if (!grid) {

        console.warn(
            '⚠️ collegesGrid غير موجود'
        );

        return;
    }


    if (
        !currentUniColleges.length
    ) {

        grid.innerHTML = `
            <div class="no-results">
                لا توجد كليات مضافة لهذه الجامعة حالياً.
            </div>
        `;

        return;
    }


    grid.innerHTML =
        currentUniColleges
            .map(
                faculty =>
                    renderFacultyCard(
                        faculty
                    )
            )
            .join('');


    /*
     * أحداث الضغط على الكلية
     */
    grid
        .querySelectorAll(
            '.college-card'
        )
        .forEach(card => {

            card.addEventListener(
                'click',
                () => {

                    const facultyId =
                        card.dataset.id;

                    showFacultyDeanships(
                        facultyId
                    );
                }
            );

        });
}


/* ============================================================
   بطاقة الكلية
   ============================================================ */

function renderFacultyCard(
    faculty
) {

    const deanships =
        getFacultyDeanships(
            faculty.id
        );


    const majorsCount =
        countFacultyMajors(
            faculty
        );


    return `
        <article
            class="college-card"
            data-id="${faculty.id}"
        >

            <div class="college-image">

                ${
                    faculty.cover_image
                        ? `
                            <img
                                src="${faculty.cover_image}"
                                alt="${escapeHtml(
                                    faculty.name || ''
                                )}"
                            >
                        `
                        : `
                            <div class="college-image-placeholder">
                                🎓
                            </div>
                        `
                }

            </div>


            <div class="college-content">

                <h3>
                    ${escapeHtml(
                        faculty.name || 'كلية'
                    )}
                </h3>


                ${
                    faculty.description
                        ? `
                            <p>
                                ${escapeHtml(
                                    faculty.description
                                )}
                            </p>
                        `
                        : ''
                }


                <div class="college-meta">

                    <span>
                        🏛️
                        ${deanships.length}
                        عمادات
                    </span>

                    <span>
                        📚
                        ${majorsCount}
                        تخصص
                    </span>

                </div>

            </div>

        </article>
    `;
}


/* ============================================================
   جلب عمادات كلية معينة
   ============================================================ */

function getFacultyDeanships(
    facultyId
) {

    return currentUniDeanships.filter(
        deanship =>
            String(deanship.faculty_id) ===
            String(facultyId)
    );
}


/* ============================================================
   عدد تخصصات الكلية
   ============================================================ */

function countFacultyMajors(
    faculty
) {

    let count = 0;


    /*
     * تخصصات مرتبطة بالكلية مباشرة
     */
    if (Array.isArray(faculty.majors)) {

        count +=
            faculty.majors.length;
    }


    /*
     * تخصصات العمادات
     */
    const deanships =
        Array.isArray(
            faculty.deanships
        )
            ? faculty.deanships
            : getFacultyDeanships(
                faculty.id
            );


    deanships.forEach(
        deanship => {

            if (
                Array.isArray(
                    deanship.majors
                )
            ) {

                count +=
                    deanship.majors.length;
            }

        }
    );


    return count;
}


/* ============================================================
   عرض عمادات كلية
   ============================================================ */

function showFacultyDeanships(
    facultyId
) {

    const faculty =
        currentUniColleges.find(
            item =>
                String(item.id) ===
                String(facultyId)
        );


    if (!faculty) {

        return;
    }


    const deanships =
        Array.isArray(
            faculty.deanships
        )
            ? faculty.deanships
            : getFacultyDeanships(
                facultyId
            );


    /*
     * إذا عندك عنصر مخصص لعرض العمادات
     */
    const grid =
        document.getElementById(
            'deanshipsGrid'
        );


    if (!grid) {

        console.warn(
            '⚠️ deanshipsGrid غير موجود'
        );

        return;
    }


    if (!deanships.length) {

        grid.innerHTML = `
            <div class="no-results">
                لا توجد عمادات تابعة لهذه الكلية حالياً.
            </div>
        `;

        return;
    }


    grid.innerHTML =
        deanships
            .map(
                deanship =>
                    renderDeanshipCard(
                        deanship
                    )
            )
            .join('');


    /*
     * الضغط على العمادة
     */
    grid
        .querySelectorAll(
            '.deanship-card'
        )
        .forEach(card => {

            card.addEventListener(
                'click',
                () => {

                    const deanshipId =
                        card.dataset.id;

                    showDeanshipMajors(
                        deanshipId
                    );
                }
            );

        });
}


/* ============================================================
   بطاقة العمادة
   ============================================================ */

function renderDeanshipCard(
    deanship
) {

    const majors =
        Array.isArray(
            deanship.majors
        )
            ? deanship.majors
            : [];


    return `
        <article
            class="deanship-card"
            data-id="${deanship.id}"
        >

            <div class="deanship-content">

                <h3>
                    ${escapeHtml(
                        deanship.name || 'عمادة'
                    )}
                </h3>


                ${
                    deanship.description
                        ? `
                            <p>
                                ${escapeHtml(
                                    deanship.description
                                )}
                            </p>
                        `
                        : ''
                }


                <div class="deanship-meta">

                    <span>
                        📚
                        ${majors.length}
                        تخصص
                    </span>

                </div>

            </div>

        </article>
    `;
}


/* ============================================================
   عرض تخصصات عمادة
   ============================================================ */

function showDeanshipMajors(
    deanshipId
) {

    const deanship =
        currentUniDeanships.find(
            item =>
                String(item.id) ===
                String(deanshipId)
        );


    if (!deanship) {

        return;
    }


    const majors =
        Array.isArray(
            deanship.majors
        )
            ? deanship.majors
            : currentUniMajors.filter(
                major =>
                    String(
                        major.deanship_id
                    ) === String(deanshipId)
            );


    const grid =
        document.getElementById(
            'majorsGrid'
        );


    if (!grid) {

        return;
    }


    if (!majors.length) {

        grid.innerHTML = `
            <div class="no-results">
                لا توجد تخصصات مضافة لهذه العمادة حالياً.
            </div>
        `;

        return;
    }


    grid.innerHTML =
        majors
            .map(
                major =>
                    renderMajorCard(
                        major
                    )
            )
            .join('');
}


/* ============================================================
   عرض جميع التخصصات
   ============================================================ */

function renderAllMajors() {

    const grid =
        document.getElementById(
            'majorsGrid'
        );


    if (!grid) {

        return;
    }


    if (!currentUniMajors.length) {

        grid.innerHTML = `
            <div class="no-results">
                لا توجد تخصصات مضافة لهذه الجامعة حالياً.
            </div>
        `;

        return;
    }


    grid.innerHTML =
        currentUniMajors
            .map(
                major =>
                    renderMajorCard(
                        major
                    )
            )
            .join('');
}


/* ============================================================
   بطاقة التخصص
   ============================================================ */

function renderMajorCard(
    major
) {

    return `
        <article
            class="major-card"
            data-id="${major.id}"
        >

            ${
                major.cover_image
                    ? `
                        <img
                            src="${major.cover_image}"
                            alt="${escapeHtml(
                                major.title || ''
                            )}"
                        >
                    `
                    : ''
            }


            <div class="major-content">

                <h3>
                    ${escapeHtml(
                        major.title || 'تخصص'
                    )}
                </h3>


                ${
                    major.description
                        ? `
                            <p>
                                ${escapeHtml(
                                    major.description
                                )}
                            </p>
                        `
                        : ''
                }


                ${
                    major.total_credit_hours
                        ? `
                            <span>
                                ${major.total_credit_hours}
                                ساعة معتمدة
                            </span>
                        `
                        : ''
                }

            </div>

        </article>
    `;
}


/* ============================================================
   العمادات العامة
   ============================================================ */

function renderGeneralDeanships() {

    const container =
        document.getElementById(
            'generalDeanshipsGrid'
        );


    if (!container) {

        /*
         * مش مشكلة إذا القسم مش موجود بالصفحة
         */
        return;
    }


    if (
        !currentGeneralDeanships.length
    ) {

        container.innerHTML = '';

        return;
    }


    container.innerHTML =
        currentGeneralDeanships
            .map(
                deanship =>
                    renderDeanshipCard(
                        deanship
                    )
            )
            .join('');
}


/* ============================================================
   رسالة الخطأ
   ============================================================ */

function showUniversityError(
    message
) {

    const nameEl =
        document.getElementById(
            'uniName'
        );


    if (nameEl) {

        nameEl.textContent =
            message;
    }


    const descriptionEl =
        document.getElementById(
            'uniDescription'
        );


    if (descriptionEl) {

        descriptionEl.textContent =
            'تعذر تحميل بيانات الجامعة من الخادم.';
    }
}


/* ============================================================
   حماية النصوص القادمة من API
   ============================================================ */

function escapeHtml(value) {

    if (value === null || value === undefined) {

        return '';
    }


    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}


/* ============================================================
   تشغيل الصفحة
   ============================================================ */

document.addEventListener(
    'DOMContentLoaded',
    () => {

        loadUniversityDetails();

    }
);
