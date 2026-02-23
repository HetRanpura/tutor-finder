// ===== TUTOR FINDER - JAVASCRIPT =====

document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    setupEventListeners();
    setupFormValidation();
    setupAnimation();
}

// ===== EVENT LISTENERS =====
function setupEventListeners() {
    // Modal functions
    const modalBtns = document.querySelectorAll('[data-modal]');
    modalBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal');
            openModal(modalId);
        });
    });

    const closeButtons = document.querySelectorAll('.close');
    closeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.modal').style.display = 'none';
        });
    });

    // Close modal on outside click
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    });

    // Navigation active state
    const navLinks = document.querySelectorAll('.sidebar-menu a');
    navLinks.forEach(link => {
        if (link.href === window.location.href) {
            link.classList.add('active');
        }
    });

    // Filter tutors
    const filterBtns = document.querySelectorAll('[data-filter]');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterTutors(this.getAttribute('data-filter'));
        });
    });

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            searchTutors(this.value);
        });
    }
}

// ===== MODAL FUNCTIONS =====
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'block';
        modal.scrollIntoView({ behavior: 'smooth' });
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
    }
}

// ===== FORM VALIDATION =====
function setupFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = 'var(--danger)';
            isValid = false;
        } else {
            input.style.borderColor = 'var(--border)';
        }

        if (input.type === 'email' && input.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(input.value)) {
                input.style.borderColor = 'var(--danger)';
                isValid = false;
            }
        }
    });

    return isValid;
}

// ===== ANIMATION FUNCTIONS =====
function setupAnimation() {
    // Intersection Observer for fade-in animations
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.6s ease-out forwards';
                entry.target.style.opacity = '0';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        observer.observe(card);
    });
}

// ===== SEARCH & FILTER =====
function searchTutors(query) {
    const tutors = document.querySelectorAll('[data-tutor]');
    query = query.toLowerCase();

    tutors.forEach(tutor => {
        const name = tutor.getAttribute('data-tutor').toLowerCase();
        const subjects = tutor.getAttribute('data-subjects').toLowerCase();

        if (name.includes(query) || subjects.includes(query)) {
            tutor.style.display = 'block';
            tutor.style.animation = 'fadeInUp 0.3s ease-out';
        } else {
            tutor.style.display = 'none';
        }
    });
}

function filterTutors(filter) {
    const tutors = document.querySelectorAll('[data-tutor]');

    tutors.forEach(tutor => {
        const rating = parseFloat(tutor.getAttribute('data-rating'));

        if (filter === 'all') {
            tutor.style.display = 'block';
        } else if (filter === 'top-rated' && rating >= 4.5) {
            tutor.style.display = 'block';
        } else if (filter === 'all-ratings') {
            tutor.style.display = 'block';
        } else {
            tutor.style.display = 'none';
        }
    });
}

// ===== SCHEDULE FUNCTIONS =====
function scheduleSession(tutorId) {
    const modal = document.getElementById('scheduleModal');
    if (modal) {
        document.getElementById('tutorIdInput').value = tutorId;
        openModal('scheduleModal');
    }
}

function cancelSchedule(scheduleId) {
    if (confirm('Are you sure you want to cancel this session?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'schedule.php';

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'cancel_schedule';
        input.value = scheduleId;

        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

function updateScheduleStatus(scheduleId, status) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'schedule.php';

    const idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'update_status';
    idInput.value = scheduleId;

    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = status;

    form.appendChild(idInput);
    form.appendChild(statusInput);
    document.body.appendChild(form);
    form.submit();
}

// ===== REEL FUNCTIONS =====
function playReel(reelId) {
    const reel = document.getElementById(`reel-${reelId}`);
    if (reel) {
        const videoUrl = reel.getAttribute('data-video');
        const modal = document.getElementById('videoModal');
        if (modal) {
            const video = modal.querySelector('video');
            if (video) {
                video.src = videoUrl;
            }
            openModal('videoModal');
            video.play();
        }
    }
}

function uploadReel() {
    const modal = document.getElementById('uploadReelModal');
    if (modal) {
        openModal('uploadReelModal');
    }
}

// ===== NOTIFICATION FUNCTIONS =====
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '100px';
    notification.style.right = '20px';
    notification.style.width = '90%';
    notification.style.maxWidth = '400px';
    notification.style.zIndex = '3000';
    notification.style.animation = 'slideDown 0.3s ease-out';

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 4000);
}

// ===== PROFILE FUNCTIONS =====
function editProfile() {
    const modal = document.getElementById('editProfileModal');
    if (modal) {
        openModal('editProfileModal');
    }
}

function saveProfile() {
    const form = document.getElementById('profileForm');
    if (form && validateForm(form)) {
        form.submit();
    }
}

// ===== UTILITY FUNCTIONS =====
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-IN', options);
}

function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const displayHour = hour % 12 || 12;
    return `${displayHour}:${minutes} ${ampm}`;
}

function getInitials(name) {
    return name
        .split(' ')
        .map(word => word[0])
        .join('')
        .toUpperCase();
}

// ===== ANIMATION HELPERS =====
function animateCounter(element, target, duration = 2000) {
    let current = 0;
    const increment = target / (duration / 16);
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
}

// ===== LAZY LOAD IMAGES =====
function setupLazyLoad() {
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.getAttribute('data-src');
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    images.forEach(img => imageObserver.observe(img));
}

// Initialize lazy load
if (document.readyState !== 'loading') {
    setupLazyLoad();
} else {
    document.addEventListener('DOMContentLoaded', setupLazyLoad);
}

// ===== UTILITY: LOGOUT =====
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}

// ===== SMOOTH SCROLL =====
function smoothScroll(target) {
    document.querySelector(target).scrollIntoView({
        behavior: 'smooth'
    });
}

// ===== COPY TO CLIPBOARD =====
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Copied to clipboard!', 'success');
    });
}

// ===== LOCAL STORAGE HELPERS =====
function saveToLocalStorage(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
}

function getFromLocalStorage(key) {
    const value = localStorage.getItem(key);
    return value ? JSON.parse(value) : null;
}

function removeFromLocalStorage(key) {
    localStorage.removeItem(key);
}