// Smooth scrolling for navigation links (removed for page navigation)

// Navbar background change on scroll
window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('navbar-scrolled');
    } else {
        navbar.classList.remove('navbar-scrolled');
    }
});

// Add animation classes on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
        }
    });
}, observerOptions);

// Observe all sections
document.querySelectorAll('section').forEach(section => {
    observer.observe(section);
});

// Contact form handling
document.getElementById('contactForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    const message = `Nama: ${formData.get('nama')}\nEmail: ${formData.get('email')}\nPesan: ${formData.get('pesan')}`;
    const whatsappUrl = `https://wa.me/6285770688658?text=${encodeURIComponent(message)}`;
    window.open(whatsappUrl, '_blank');
});

// Load dynamic content
async function loadNews() {
    const news = await getNews();
    const container = document.getElementById('newsContainer');
    if (!container) return;

    container.innerHTML = '';
    news.forEach(item => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-4';
        col.innerHTML = ` 
            <a href="detail_berita.php?id=${item.id}" class="text-decoration-none text-dark">
                <div class="card h-100 border-0 shadow-lg">
                    <img src="${item.image}" class="card-img-top" alt="${item.title}">
                    <div class="card-body">
                        <h6 class="card-title text-success fw-bold">${item.title}</h6>
                        <p class="card-text">${item.description}</p>
                        <small class="text-muted">${item.date}</small>
                    </div>
                </div>
            </a>
        `;
        container.appendChild(col);
    });
}

async function loadTeachers() {
    const teachers = await getTeachers();
    const container = document.getElementById('teachersContainer');
    if (!container) return;

    container.innerHTML = '';
    teachers.forEach(teacher => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-4';
        col.innerHTML = `
            <div class="card h-100 border-0 shadow-lg">
                <img src="${teacher.image}" class="card-img-top" alt="${teacher.name}" style="height: 250px; object-fit: cover;">
                <div class="card-body text-center">
                    <h6 class="card-title text-success fw-bold">${teacher.name}</h6>
                    <p class="card-text">${teacher.subject}</p>
                </div>
            </div>
        `;
        container.appendChild(col);
    });
}

async function loadPrograms() {
    const programs = await getPrograms();
    const container = document.getElementById('programsContainer');
    if (!container) return;

    container.innerHTML = '';
    programs.forEach(program => {
        const col = document.createElement('div');
        col.className = 'col-md-6 mb-4';
        col.innerHTML = `
            <div class="card h-100 border-0 shadow-lg">
                <div class="card-body text-center">
                    <h5 class="card-title text-success fw-bold">${program.title}</h5>
                    <p class="card-text">${program.description}</p>
                </div>
            </div>
        `;
        container.appendChild(col);
    });
}

async function loadExtracurricular() {
    const extracurricular = await getExtracurricular();
    const container = document.getElementById('extracurricularContainer');
    if (!container) return;

    container.innerHTML = '';
    extracurricular.forEach(activity => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-4';
        col.innerHTML = `
            <div class="card h-100 border-0 shadow-lg">
                <div class="card-body text-center">
                    <h5 class="card-title text-success fw-bold">${activity.title}</h5>
                    <p class="card-text">${activity.description}</p>
                </div>
            </div>
        `;
        container.appendChild(col);
    });
}

async function loadNewsDetail() {
    const container = document.getElementById('newsDetailContainer');
    if (!container) return;

    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');

    if (!id) {
        container.innerHTML = '<div class="container py-5 text-center" style="margin-top:100px;"><div class="alert alert-danger">ID Berita tidak ditemukan.</div><a href="index.php" class="btn btn-success mt-3">Kembali</a></div>';
        return;
    }

    const news = await getNews();
    const item = news.find(n => n.id == id);

    // Ambil beberapa berita lain untuk ditampilkan di sidebar
    const otherNews = news.filter(n => n.id != id).slice(0, 3);

    if (!item) {
        container.innerHTML = '<div class="container py-5 text-center" style="margin-top:100px;"><div class="alert alert-danger">Berita tidak ditemukan.</div><a href="index.php" class="btn btn-success mt-3">Kembali</a></div>';
        return;
    }

    document.title = `${item.title} - MTS Anwarul Hidayah`;

    container.innerHTML = `
        <div class="container" style="margin-top: 30px; margin-bottom: 60px;">
            <div class="row">
                <!-- Konten Utama: Gambar dan Deskripsi Lengkap -->
                <div class="col-lg-8 mb-4">
                    <div class="card detail-card shadow">
                        <img src="${item.image}" class="card-img-top w-100" alt="${item.title}" style="max-height: 450px; object-fit: cover;">
                        <div class="card-body p-4 p-md-5">
                            <span class="badge bg-success mb-3 px-3 py-2 rounded-pill">Berita Terbaru</span>
                            <h1 class="fw-bold text-dark mb-3" style="line-height: 1.3;">${item.title}</h1>
                            <div class="d-flex align-items-center text-muted mb-4">
                                <div class="me-3"><i class="far fa-calendar-alt text-success me-2"></i>${item.date}</div>
                                <div><i class="far fa-user text-success me-2"></i>Admin Madrasah</div>
                            </div>
                            <hr class="my-4">
                            <div class="news-content fs-5" style="line-height: 1.9; color: #444; text-align: justify;">
                                ${item.description.replace(/\n/g, '<br><br>')}
                            </div>
                            <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <a href="index.php" class="btn btn-outline-success px-4 rounded-pill">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="text-muted small fw-bold me-2">BAGIKAN:</span>
                                    <a href="#" class="share-btn share-wa"><i class="fab fa-whatsapp"></i></a>
                                    <a href="#" class="share-btn share-fb"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="share-btn share-tw"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar: Rekomendasi Berita Lainnya -->
                <div class="col-lg-4">
                    <div class="card sidebar-card p-4 mb-4 bg-white shadow-sm">
                        <h5 class="fw-bold mb-3 text-success border-bottom pb-2">Berita Lainnya</h5>
                        <div class="list-group list-group-flush">
                            ${otherNews.map(news => `
                                <a href="detail_berita.php?id=${news.id}" class="list-group-item list-group-item-action border-0 px-0 py-3 d-flex gap-3">
                                    <img src="${news.image}" class="rounded" style="width: 80px; height: 60px; object-fit: cover;">
                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark small">${news.title.substring(0, 50)}...</h6>
                                        <small class="text-muted">${news.date}</small>
                                    </div>
                                </a>
                            `).join('')}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Initialize dynamic content on page load
document.addEventListener('DOMContentLoaded', function () {
    loadNews();
    loadNewsDetail();
    loadTeachers();
    loadPrograms();
    loadExtracurricular();
});

// Add loading animation for images
document.querySelectorAll('img').forEach(img => {
    img.addEventListener('load', function () {
        this.classList.add('loaded');
    });
});

// Initialize tooltips if needed
const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});

// Gallery modal functionality
document.querySelectorAll('.gallery-img').forEach(img => {
    img.addEventListener('click', function () {
        const modalImage = document.getElementById('modalImage');
        modalImage.src = this.getAttribute('data-src');
        modalImage.alt = this.alt;
    });
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
