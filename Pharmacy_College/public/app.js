/* ==========================================================================
   INTERACTIVE JAVASCRIPT - SR GROUP OF INSTITUTIONS (COLLEGE OF PHARMACY), JHANSI
   ========================================================================== */

// Ensure page always starts at the top hero section without anchor scrolling
if ('scrollRestoration' in history) {
  history.scrollRestoration = 'manual';
}
window.scrollTo(0, 0);

document.addEventListener('DOMContentLoaded', () => {
  window.scrollTo(0, 0);
  // --- Initialization ---
  initSlider();
  initNoticeTicker();
  initEnquiryModal();
  initMobileNav();
  initTabs();
  initErpPortal();
  initForms();
  initDownloads();
  initResearchTabs();
  initNewsEvents();
  initGalleryModal();
  initTestimonialSlider();
  startStatsCounter();
});

function initMobileNav() {
  const hamburger = document.getElementById('mobile-hamburger') || document.querySelector('.mobile-toggle');
  const drawer = document.getElementById('mobile-nav-drawer');
  const overlay = document.getElementById('mobile-nav-overlay');

  const openDrawer = () => {
    if (drawer) drawer.classList.add('active');
    if (overlay) overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  };

  const closeDrawer = () => {
    if (drawer) drawer.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
    document.body.style.overflow = '';
  };

  window.closeMobileDrawer = closeDrawer;

  if (hamburger) {
    hamburger.addEventListener('click', (e) => {
      e.stopPropagation();
      openDrawer();
    });
  }

  if (overlay) {
    overlay.addEventListener('click', closeDrawer);
  }

  if (drawer) {
    drawer.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', closeDrawer);
    });
  }
}

function initPharmacyNewsTabs() {
  const tabBtns = document.querySelectorAll('.news-tab-btn, .srgi-news-tab');
  const items = document.querySelectorAll('.news-row-item');

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      tabBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.getAttribute('data-news-tab');

      items.forEach(item => {
        if (cat === 'all' || item.getAttribute('data-category') === cat) {
          item.style.display = 'flex';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });

  const applyTrigger = document.getElementById('open-apply-modal-btn');
  const heroApply = document.getElementById('hero-apply-btn');
  const modal = document.getElementById('enquiry-modal');
  
  [applyTrigger, heroApply].forEach(trigger => {
    if (trigger && modal) {
      trigger.addEventListener('click', (e) => {
        e.preventDefault();
        modal.classList.add('active');
      });
    }
  });

  window.openEnquiryModal = function(course) {
    if (modal) {
      modal.classList.add('active');
      const select = document.getElementById('enquiry-branch');
      if (select && course) {
        select.value = course;
      }
    }
  };

  window.closeEnquiryModal = function() {
    if (modal) {
      modal.classList.remove('active');
    }
  };

  const contactAdmissionsForm = document.getElementById('contact-admission-form');
  if (contactAdmissionsForm) {
    contactAdmissionsForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('contact-name').value;
      showToast(`Thank you, ${name}! Your admission enquiry has been submitted. Our admission counselor will call you shortly.`, 'success');
      contactAdmissionsForm.reset();
    });
  }
}

// ==========================================================================
// 1. HASH ROUTER (Single Page Application Router)
// ==========================================================================
const validRoutes = [
  'home', 'about', 'departments', 'academics', 'admissions', 'research',
  'life-at-srgi', 'achievements', 'placement', 'iqac', 'erp', 'career',
  'nirf', 'alumni', 'downloads', 'contact'
];

function initRouter() {
  const handleRoute = () => {
    let hash = window.location.hash.substring(2); // Strip "#/"
    if (!hash || !validRoutes.includes(hash)) {
      hash = 'home';
      window.location.hash = '#/home';
    }

    // Toggle active view sections
    document.querySelectorAll('.page-view').forEach(view => {
      if (view.id === `page-${hash}`) {
        view.classList.add('active');
      } else {
        view.classList.remove('active');
      }
    });

    // Update active state in Navigation Links (Desktop & Mobile)
    document.querySelectorAll('.nav-item').forEach(item => {
      const link = item.querySelector('.nav-link');
      if (link && link.getAttribute('href') === `#/${hash}`) {
        item.classList.add('active');
      } else {
        item.classList.remove('active');
      }
    });

    // Close mobile drawer on route change
    closeMobileDrawer();

    // Scroll smoothly to top
    window.scrollTo({ top: 0, behavior: 'smooth' });

    // Trigger page-specific animations
    if (hash === 'home') {
      startStatsCounter();
    }
  };

  window.addEventListener('hashchange', handleRoute);
  handleRoute(); // Run once on startup
}

// ==========================================================================
// 2. HERO SLIDER BANNER
// ==========================================================================
function initSlider() {
  const slides = document.querySelectorAll('.slide');
  const dotsContainer = document.querySelector('.slider-dots');
  let currentSlide = 0;
  let slideInterval;

  if (slides.length === 0) return;
  if (slides.length === 1) {
    if (dotsContainer) dotsContainer.style.display = 'none';
    return;
  }

  // Create dot indicators
  if (dotsContainer) {
    dotsContainer.innerHTML = '';
    slides.forEach((_, idx) => {
      const dot = document.createElement('div');
      dot.className = `dot ${idx === 0 ? 'active' : ''}`;
      dot.addEventListener('click', () => goToSlide(idx));
      dotsContainer.appendChild(dot);
    });
  }

  const dots = document.querySelectorAll('.dot');

  function goToSlide(idx) {
    slides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');
    currentSlide = idx;
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
    resetTimer();
  }

  function nextSlide() {
    let next = (currentSlide + 1) % slides.length;
    goToSlide(next);
  }

  function resetTimer() {
    clearInterval(slideInterval);
    slideInterval = setInterval(nextSlide, 6000);
  }

  resetTimer();
}

// ==========================================================================
// 3. STATS COUNT-UP ANIMATION
// ==========================================================================
function startStatsCounter() {
  const stats = document.querySelectorAll('.stat-number, .srgi-strength-num[data-target]');
  if (stats.length === 0) return;

  const runCounter = (stat) => {
    const targetAttr = stat.getAttribute('data-target');
    if (!targetAttr) return;

    const isFloat = targetAttr.includes('.');
    const target = isFloat ? parseFloat(targetAttr) : parseInt(targetAttr, 10);
    if (isNaN(target)) return;
    const suffix = stat.getAttribute('data-suffix') ?? (target === 95 ? '%+' : '+');
    
    if (stat.counterInterval) {
      clearInterval(stat.counterInterval);
    }
    
    let count = 0;
    const duration = 1800; // ms
    const totalSteps = 60;
    const increment = target / totalSteps;
    const stepTime = Math.floor(duration / totalSteps);

    stat.counterInterval = setInterval(() => {
      count += increment;
      if (count >= target) {
        stat.innerText = target + suffix;
        clearInterval(stat.counterInterval);
      } else {
        stat.innerText = (isFloat ? count.toFixed(1) : Math.floor(count)) + suffix;
      }
    }, stepTime);
  };

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          runCounter(entry.target);
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });

    stats.forEach(stat => observer.observe(stat));
  } else {
    stats.forEach(stat => runCounter(stat));
  }
}

// ==========================================================================
// 4. NOTICE TICKER FEED & NOTICES
// ==========================================================================
const noticeFeed = [
  "Admission open for Session 2026-2027 (B.Tech, M.Tech, MBA, Diploma in Engineering)",
  "Campus Placement Drive by TCS, Wipro, and Infosys scheduled for next week",
  "R&D Cell announces funding opportunities for innovative student projects",
  "National Conference on Advanced Computational intelligence (NCACI-2026) registration active"
];

function initNoticeTicker() {
  const tickerContent = document.getElementById('ticker-content');
  if (!tickerContent) return;

  // Preserve live database notices when rendered server-side in Blade
  if (tickerContent.querySelectorAll('.ticker-item').length > 0) {
    return;
  }

  tickerContent.innerHTML = '';
  noticeFeed.forEach(notice => {
    const item = document.createElement('span');
    item.className = 'ticker-item';
    item.innerHTML = `${notice} <span class="ticker-badge">New</span>`;
    tickerContent.appendChild(item);
  });
}

// ==========================================================================
// 5. ENQUIRY MODAL / STICKY SLIDE-OUT PANEL
// ==========================================================================
function initEnquiryModal() {
  const stickyBtn = document.getElementById('enquiry-sticky-btn');
  const modalOverlay = document.getElementById('enquiry-modal');
  const closeBtn = document.getElementById('enquiry-modal-close');

  if (!stickyBtn || !modalOverlay) return;

  stickyBtn.addEventListener('click', () => {
    modalOverlay.classList.add('active');
  });

  closeBtn.addEventListener('click', () => {
    modalOverlay.classList.remove('active');
  });

  modalOverlay.addEventListener('click', (e) => {
    if (e.target === modalOverlay) {
      modalOverlay.classList.remove('active');
    }
  });
}



// ==========================================================================
// 7. TAB SYSTEM (For Departments Showcase)
// ==========================================================================
function initTabs() {
  const tabs = document.querySelectorAll('.dept-tab-btn');
  const panels = document.querySelectorAll('.dept-content-panel');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const target = tab.getAttribute('data-target');

      tabs.forEach(t => t.classList.remove('active'));
      panels.forEach(p => p.classList.remove('active'));

      tab.classList.add('active');
      const targetPanel = document.getElementById(target);
      if (targetPanel) targetPanel.classList.add('active');
    });
  });
}

// ==========================================================================
// 8. INTERACTIVE MOCK ERP SYSTEM
// ==========================================================================
const mockERPData = {
  student: {
    username: 'student',
    password: 'password',
    name: 'Rohit Sharma',
    roll: '2301330100045',
    course: 'B.Tech - Computer Science & Engineering (Sem V)',
    attendance: '84.6%',
    attendanceClass: 'success',
    timetable: [
      { time: '09:30 AM - 10:30 AM', subject: 'Database Management Systems (L)', room: 'LH-201' },
      { time: '10:30 AM - 11:30 AM', subject: 'Compiler Design (L)', room: 'LH-201' },
      { time: '11:45 AM - 01:15 PM', subject: 'Design & Analysis of Algorithms (P)', room: 'Lab-4' },
      { time: '02:00 PM - 03:00 PM', subject: 'Web Technology (L)', room: 'LH-203' }
    ],
    marks: [
      { code: 'KCS-501', subject: 'Database Management Systems', sessional: '28/30', classTest: '14/15' },
      { code: 'KCS-502', subject: 'Compiler Design', sessional: '26/30', classTest: '13/15' },
      { code: 'KCS-503', subject: 'Design & Analysis of Algorithms', sessional: '29/30', classTest: '15/15' },
      { code: 'KIT-501', subject: 'Web Technology', sessional: '27/30', classTest: '12/15' }
    ],
    dues: '₹ 12,500 (Semester Exam Fee)'
  },
  faculty: {
    username: 'faculty',
    password: 'password',
    name: 'Dr. Alok Kumar',
    designation: 'Professor & Head (CSE Department)',
    courses: [
      { name: 'B.Tech V Sem - Compiler Design', studentsCount: 64, progress: '78%' },
      { name: 'B.Tech VII Sem - Artificial Intelligence', studentsCount: 58, progress: '85%' }
    ],
    students: [
      { roll: '01', name: 'Abhishek Mishra', attendance: 'Present' },
      { roll: '02', name: 'Anjali Gupta', attendance: 'Present' },
      { roll: '03', name: 'Divyansh Singh', attendance: 'Absent' },
      { roll: '04', name: 'Kajal Verma', attendance: 'Present' },
      { roll: '05', name: 'Praveen Yadav', attendance: 'Present' }
    ]
  }
};

function initErpPortal() {
  const loginForm = document.getElementById('erp-login-form');
  const portalView = document.getElementById('erp-portal-view');
  const roleButtons = document.querySelectorAll('.role-btn');
  let selectedRole = 'student'; // Default

  if (!loginForm) return;

  // Role toggle
  roleButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      roleButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      selectedRole = btn.getAttribute('data-role');
      
      // Auto-fill demo credentials to make testing easier for user!
      document.getElementById('erp-username').value = mockERPData[selectedRole].username;
      document.getElementById('erp-password').value = mockERPData[selectedRole].password;
    });
  });

  // Handle Login Submit
  loginForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const user = document.getElementById('erp-username').value.trim();
    const pass = document.getElementById('erp-password').value.trim();

    const expectedUser = mockERPData[selectedRole].username;
    const expectedPass = mockERPData[selectedRole].password;

    if (user === expectedUser && pass === expectedPass) {
      showToast(`Welcome back, ${mockERPData[selectedRole].name}!`, 'success');
      renderDashboard(selectedRole);
    } else {
      showToast('Invalid Username or Password! (Use: student/password or faculty/password)', 'error');
    }
  });
}

function renderDashboard(role) {
  const portalView = document.getElementById('erp-portal-view');
  const data = mockERPData[role];

  let dashboardHtml = '';

  if (role === 'student') {
    dashboardHtml = `
      <div class="erp-dashboard">
        <div class="dashboard-header">
          <div>
            <h3>${data.name}</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted);">${data.course} | Roll: ${data.roll}</p>
          </div>
          <button class="btn btn-primary" style="padding: 6px 15px; font-size: 0.8rem;" onclick="logoutERP()">Logout</button>
        </div>
        
        <div class="dashboard-grid">
          <div class="db-card success">
            <h4>Attendance Percentage</h4>
            <p class="value" style="color: var(--secondary-green);">${data.attendance}</p>
            <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 5px;">Status: Satisfactory (Safe)</p>
          </div>
          <div class="db-card accent">
            <h4>Outstanding Academic Dues</h4>
            <p class="value" style="color: var(--accent-red); font-size: 1.4rem; margin-top: 5px;">${data.dues}</p>
          </div>
        </div>

        <div class="dept-list-box" style="margin-top: 30px;">
          <h4 style="font-size: 1.1rem; margin-bottom: 15px;">Today's Class Timetable</h4>
          <table class="fee-table" style="font-size: 0.85rem; margin-bottom: 30px;">
            <thead>
              <tr>
                <th>Time Duration</th>
                <th>Subject Name</th>
                <th>Lecture Hall</th>
              </tr>
            </thead>
            <tbody>
              ${data.timetable.map(slot => `
                <tr>
                  <td><strong>${slot.time}</strong></td>
                  <td>${slot.subject}</td>
                  <td><span class="top-btn" style="background-color: var(--bg-light); color: var(--primary-blue); font-size: 0.75rem;">${slot.room}</span></td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>

        <div class="dept-list-box">
          <h4 style="font-size: 1.1rem; margin-bottom: 15px;">Sessional Marks (Continuous Evaluation)</h4>
          <table class="fee-table" style="font-size: 0.85rem;">
            <thead>
              <tr>
                <th>Code</th>
                <th>Subject Title</th>
                <th>Sessional (30)</th>
                <th>Class Test (15)</th>
              </tr>
            </thead>
            <tbody>
              ${data.marks.map(sub => `
                <tr>
                  <td><code>${sub.code}</code></td>
                  <td>${sub.subject}</td>
                  <td><strong>${sub.sessional}</strong></td>
                  <td>${sub.classTest}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    `;
  } else {
    // Faculty dashboard
    dashboardHtml = `
      <div class="erp-dashboard">
        <div class="dashboard-header">
          <div>
            <h3>${data.name}</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted);">${data.designation}</p>
          </div>
          <button class="btn btn-primary" style="padding: 6px 15px; font-size: 0.8rem;" onclick="logoutERP()">Logout</button>
        </div>

        <div class="dashboard-grid">
          ${data.courses.map(course => `
            <div class="db-card">
              <h4>${course.name}</h4>
              <p class="value" style="font-size: 1.5rem; margin-top: 5px;">${course.studentsCount} Students</p>
              <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 5px;">Syllabus Covered: ${course.progress}</p>
            </div>
          `).join('')}
        </div>

        <div class="dept-list-box" style="margin-top: 30px;">
          <h4 style="font-size: 1.1rem; margin-bottom: 15px;">Mark Today's Attendance (B.Tech CSE V Sem)</h4>
          <form id="attendance-submit-form" onsubmit="event.preventDefault(); submitMockAttendance();">
            <table class="fee-table" style="font-size: 0.85rem; margin-bottom: 20px;">
              <thead>
                <tr>
                  <th style="width: 80px;">Roll No.</th>
                  <th>Student Name</th>
                  <th style="text-align: center; width: 120px;">Attendance Status</th>
                </tr>
              </thead>
              <tbody>
                ${data.students.map((student, idx) => `
                  <tr>
                    <td><strong>0${student.roll}</strong></td>
                    <td>${student.name}</td>
                    <td style="text-align: center;">
                      <label style="margin-right: 12px; font-weight: 500; cursor:pointer;">
                        <input type="radio" name="att-${idx}" value="Present" checked> P
                      </label>
                      <label style="font-weight: 500; cursor:pointer;">
                        <input type="radio" name="att-${idx}" value="Absent"> A
                      </label>
                    </td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
            <button type="submit" class="btn btn-primary" style="padding: 10px 24px; font-size: 0.85rem;">Submit Class Attendance</button>
          </form>
        </div>
      </div>
    `;
  }

  portalView.innerHTML = dashboardHtml;
}

// Global functions for inline ERP events
window.logoutERP = function() {
  const portalView = document.getElementById('erp-portal-view');
  portalView.innerHTML = `
    <div class="erp-container">
      <div class="erp-header">
        <h3>SRGI ERP Portal</h3>
        <p>College of Science & Engineering, Jhansi</p>
      </div>
      <div class="erp-body">
        <div class="role-tabs">
          <button class="role-btn active" data-role="student">Student Portal</button>
          <button class="role-btn" data-role="faculty">Faculty Portal</button>
        </div>
        <form id="erp-login-form">
          <div class="form-group">
            <label for="erp-username">Username / Roll No</label>
            <input type="text" id="erp-username" class="form-control" placeholder="Enter student" value="student" required autocomplete="off">
          </div>
          <div class="form-group" style="margin-bottom: 25px;">
            <label for="erp-password">Security Password</label>
            <input type="password" id="erp-password" class="form-control" placeholder="Enter password" value="password" required>
          </div>
          <button type="submit" class="btn btn-primary" style="width: 100%;">Access Account</button>
        </form>
      </div>
    </div>
  `;
  // Rebind event listeners
  initErpPortal();
  showToast('Logged out successfully', 'success');
};

window.submitMockAttendance = function() {
  showToast('Attendance recorded and updated in database successfully!', 'success');
  // Scroll to dashboard header
  window.scrollTo({ top: 300, behavior: 'smooth' });
};

// ==========================================================================
// 9. FORMS SUBMISSION ENGINE & MOCK VALIDATIONS
// ==========================================================================
function initForms() {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  // Sticky Enquiry Form (connected to Laravel backend)
  const stickyForm = document.getElementById('sticky-enquiry-form');
  if (stickyForm) {
    stickyForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = document.getElementById('enquiry-name').value.trim();
      const phone = document.getElementById('enquiry-phone').value.trim();
      const email = document.getElementById('enquiry-email').value.trim();
      const course_name = document.getElementById('enquiry-branch').value;

      try {
        const res = await fetch('/enquiries', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ student_name: name, phone, email, course_name })
        });
        const data = await res.json();
        if (res.ok) {
          const modal = document.getElementById('enquiry-modal');
          if (modal) modal.classList.remove('active');
          showToast(data.message || `Thank you, ${name}! Your enquiry has been saved.`, 'success');
          stickyForm.reset();
        } else {
          showToast(data.message || 'Please check all required enquiry fields.', 'error');
        }
      } catch (err) {
        showToast('Could not submit enquiry. Please try again.', 'error');
      }
    });
  }

  // Admissions Page Form
  const admissionsForm = document.getElementById('admissions-apply-form');
  if (admissionsForm) {
    admissionsForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('apply-name').value;
      showToast(`Application submitted successfully! Registration receipt generated for ${name}.`, 'success');
      admissionsForm.reset();
    });
  }

  // Contact Page Form (connected to Laravel backend)
  const contactForm = document.getElementById('contact-us-form');
  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = document.getElementById('contact-name').value.trim();
      const phone = document.getElementById('contact-phone').value.trim();
      const email = document.getElementById('contact-email').value.trim();
      const message = document.getElementById('contact-msg').value.trim();

      try {
        const res = await fetch('/contact', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ name, phone, email, message })
        });
        const data = await res.json();
        if (res.ok) {
          showToast(data.message || `Message sent successfully, ${name}! We will get back to you shortly.`, 'success');
          contactForm.reset();
        } else {
          showToast(data.message || 'Please fill all contact fields correctly.', 'error');
        }
      } catch (err) {
        showToast('Could not send message. Please try again.', 'error');
      }
    });
  }

  // Careers Page Form
  const careerForm = document.getElementById('career-apply-form');
  if (careerForm) {
    careerForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('career-name').value;
      showToast(`Application submitted for Dr./Mr./Ms. ${name}. Thank you for applying at CSE Jhansi.`, 'success');
      careerForm.reset();
    });
  }

  // Alumni Registration Form
  const alumniForm = document.getElementById('alumni-reg-form');
  if (alumniForm) {
    alumniForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('alumni-name').value;
      showToast(`Thank you ${name}! You have been registered in the CSE Alumni Association.`, 'success');
      alumniForm.reset();
    });
  }
}

// ==========================================================================
// 10. DOWNLOADS PAGE MANAGER
// ==========================================================================
function initDownloads() {
  const downloadBtns = document.querySelectorAll('.download-action-btn');
  downloadBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const parent = btn.closest('.download-card');
      const title = parent.querySelector('h4').innerText;
      showToast(`Downloading: ${title}... (Mock File Started)`, 'success');
    });
  });
}

// ==========================================================================
// 11. TOAST NOTIFICATION UTILITY
// ==========================================================================
function showToast(message, type = 'success') {
  // Create toast container if not exists
  let container = document.getElementById('toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = 'toast';
  
  // Icon and border color based on type
  if (type === 'error') {
    toast.style.borderLeftColor = 'var(--accent-red)';
    toast.innerHTML = `<i class="fa-solid fa-triangle-exclamation" style="color: #dc2626;"></i> <span style="margin-left: 6px;">${message}</span>`;
  } else {
    toast.style.borderLeftColor = 'var(--secondary-green)';
    toast.innerHTML = `<i class="fa-solid fa-circle-check" style="color: var(--secondary-green);"></i> <span style="margin-left: 6px;">${message}</span>`;
  }

  container.appendChild(toast);

  // Auto-remove after 4 seconds
  setTimeout(() => {
    toast.style.animation = 'slideIn 0.3s reverse forwards';
    setTimeout(() => {
      toast.remove();
    }, 300);
  }, 4000);
}

// ==========================================================================
// 12. RESEARCH & INNOVATION TABS INTERACTIVITY
// ==========================================================================
function initResearchTabs() {
  const tabButtons = document.querySelectorAll('.r-tab-btn');
  const panels = document.querySelectorAll('.r-panel');

  tabButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-tab');

      // Deactivate all buttons & panels
      tabButtons.forEach(b => b.classList.remove('active'));
      panels.forEach(p => p.classList.remove('active'));

      // Activate clicked button & its corresponding panel
      btn.classList.add('active');
      const targetPanel = document.getElementById(targetId);
      if (targetPanel) {
        targetPanel.classList.add('active');
      }
    });
  });
}

// ==========================================================================
// 13. NEWS & EVENTS SLIDERS AND CAROUSELS INTERACTIVITY
// ==========================================================================
function initNewsEvents() {
  // --- News Slider ---
  const slides = document.querySelectorAll('.news-slide');
  const prevBtn = document.querySelector('.news-prev');
  const nextBtn = document.querySelector('.news-next');
  let currentNewsIdx = 0;
  let newsInterval;

  if (slides.length > 0) {
    function showSlide(idx) {
      slides[currentNewsIdx].classList.remove('active');
      currentNewsIdx = (idx + slides.length) % slides.length;
      slides[currentNewsIdx].classList.add('active');
    }

    function startNewsTimer() {
      clearInterval(newsInterval);
      newsInterval = setInterval(() => {
        showSlide(currentNewsIdx + 1);
      }, 5000);
    }

    if (prevBtn && nextBtn) {
      prevBtn.addEventListener('click', () => {
        showSlide(currentNewsIdx - 1);
        startNewsTimer();
      });
      nextBtn.addEventListener('click', () => {
        showSlide(currentNewsIdx + 1);
        startNewsTimer();
      });
    }
    startNewsTimer();
  }

  // --- Events Vertical Carousel ---
  const scroller = document.getElementById('events-scroller');
  const btnUp = document.querySelector('.events-up');
  const btnDown = document.querySelector('.events-down');
  let autoScrollInterval;

  if (scroller) {
    // Scroll distance is card height + margin (105px + 15px = 120px)
    const cardHeight = 120; 

    function scrollDown() {
      scroller.style.transition = 'transform 0.5s ease-in-out';
      scroller.style.transform = `translateY(-${cardHeight}px)`;
      
      // After transition, append the first card to the end and reset scroller position
      setTimeout(() => {
        scroller.style.transition = 'none';
        const firstCard = scroller.firstElementChild;
        if (firstCard) {
          scroller.appendChild(firstCard);
        }
        scroller.style.transform = 'translateY(0)';
      }, 500);
    }

    function scrollUp() {
      // Move first card to the end (temporary offset) then slide it in
      scroller.style.transition = 'none';
      const lastCard = scroller.lastElementChild;
      if (lastCard) {
        scroller.insertBefore(lastCard, scroller.firstElementChild);
      }
      scroller.style.transform = `translateY(-${cardHeight}px)`;
      
      setTimeout(() => {
        scroller.style.transition = 'transform 0.5s ease-in-out';
        scroller.style.transform = 'translateY(0)';
      }, 50);
    }

    function startAutoScroll() {
      clearInterval(autoScrollInterval);
      autoScrollInterval = setInterval(scrollDown, 4000);
    }

    if (btnUp) {
      btnUp.addEventListener('click', () => {
        scrollUp();
        startAutoScroll();
      });
    }

    if (btnDown) {
      btnDown.addEventListener('click', () => {
        scrollDown();
        startAutoScroll();
      });
    }

    // Start auto scrolling on load
    startAutoScroll();
  }
}

// ==========================================================================
// 14. PHOTO & VIDEO GALLERY CAROUSEL AND MODAL LIGHTBOX
// ==========================================================================
function initGalleryModal() {
  // Video Popup Lightbox
  const videoItems = document.querySelectorAll('.video-item');
  const modal = document.getElementById('gallery-video-modal');
  const iframe = document.getElementById('gallery-video-iframe');
  const closeBtn = document.querySelector('.video-modal-close');
  const overlay = document.querySelector('.video-modal-overlay');

  if (modal && iframe) {
    videoItems.forEach(item => {
      item.addEventListener('click', () => {
        const videoSrc = item.getAttribute('data-video-src');
        if (videoSrc) {
          iframe.src = videoSrc;
          modal.classList.add('active');
        }
      });
    });

    const closeModal = () => {
      modal.classList.remove('active');
      iframe.src = '';
    };

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (overlay) overlay.addEventListener('click', closeModal);
  }

  // Tab Switcher for Gallery
  const tabButtons = document.querySelectorAll('.gallery-tab-btn');
  const tabContents = document.querySelectorAll('.gallery-tab-content');

  tabButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-gallery-tab');

      tabButtons.forEach(b => b.classList.remove('active'));
      tabContents.forEach(c => c.classList.remove('active'));

      btn.classList.add('active');
      const targetContent = document.getElementById(targetId);
      if (targetContent) {
        targetContent.classList.add('active');
      }
    });
  });
}

// ==========================================================================
// 15. STUDENT TESTIMONIALS SLIDER (3 Cards Carousel)
// ==========================================================================
function initTestimonialSlider() {
  const track = document.getElementById('testiTrack');
  const viewport = document.getElementById('testiViewport');
  const prevBtn = document.getElementById('testiPrevBtn');
  const nextBtn = document.getElementById('testiNextBtn');
  const dotsContainer = document.getElementById('testiDots');

  if (!track || !viewport) return;

  const slides = track.querySelectorAll('.testi-slide');
  if (slides.length === 0) return;

  let currentIndex = 0;
  let autoSlideTimer = null;

  function getCardsPerView() {
    const w = window.innerWidth;
    if (w < 641) return 1;
    if (w < 992) return 2;
    return 3;
  }

  function getMaxIndex() {
    return Math.max(0, slides.length - getCardsPerView());
  }

  function renderDots() {
    if (!dotsContainer) return;
    dotsContainer.innerHTML = '';
    const maxIdx = getMaxIndex();
    for (let i = 0; i <= maxIdx; i++) {
      const dot = document.createElement('button');
      dot.className = 'testi-dot' + (i === currentIndex ? ' active' : '');
      dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      dot.addEventListener('click', () => {
        currentIndex = i;
        updateSlider();
        restartAutoSlide();
      });
      dotsContainer.appendChild(dot);
    }
  }

  function updateSlider() {
    const maxIdx = getMaxIndex();
    if (currentIndex > maxIdx) currentIndex = maxIdx;
    if (currentIndex < 0) currentIndex = 0;

    const perView = getCardsPerView();
    const slide = slides[0];
    if (!slide) return;

    const slideWidth = slide.getBoundingClientRect().width;
    const gap = perView > 1 ? 20 : 0;
    const moveAmount = currentIndex * (slideWidth + gap);
    track.style.transform = `translateX(-${moveAmount}px)`;

    if (dotsContainer) {
      dotsContainer.querySelectorAll('.testi-dot').forEach((dot, idx) => {
        dot.classList.toggle('active', idx === currentIndex);
      });
    }
  }

  function nextSlide() {
    const maxIdx = getMaxIndex();
    currentIndex = currentIndex >= maxIdx ? 0 : currentIndex + 1;
    updateSlider();
  }

  function prevSlide() {
    const maxIdx = getMaxIndex();
    currentIndex = currentIndex <= 0 ? maxIdx : currentIndex - 1;
    updateSlider();
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      nextSlide();
      restartAutoSlide();
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      prevSlide();
      restartAutoSlide();
    });
  }

  function startAutoSlide() {
    stopAutoSlide();
    autoSlideTimer = setInterval(nextSlide, 4500);
  }

  function stopAutoSlide() {
    if (autoSlideTimer) {
      clearInterval(autoSlideTimer);
      autoSlideTimer = null;
    }
  }

  function restartAutoSlide() {
    stopAutoSlide();
    startAutoSlide();
  }

  viewport.addEventListener('mouseenter', stopAutoSlide);
  viewport.addEventListener('mouseleave', startAutoSlide);

  window.addEventListener('resize', () => {
    renderDots();
    updateSlider();
  });

  renderDots();
  updateSlider();
  startAutoSlide();
}
