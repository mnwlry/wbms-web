// ========================
// UTILITY FUNCTIONS
// ========================
const select = (el, all = false) => {
  el = el.trim();
  return all ? [...document.querySelectorAll(el)] : document.querySelector(el);
};

const on = (type, el, listener, all = false) => {
  const elements = select(el, all);
  if (all) elements.forEach(e => e.addEventListener(type, listener));
  else elements.addEventListener(type, listener);
};

const onscroll = (el, listener) => el.addEventListener('scroll', listener);

// ========================
// CORE INITIALIZATION
// ========================
document.addEventListener("DOMContentLoaded", function() {
  initPasswordToggle();
  initErrorModal();
  initSidebar();
  initNavbarScroll();
  initHeaderScroll();
  initBackToTop();
  initTooltips();
  initEditors();
  initFormValidation();
  initDataTables();
  initCharts();
  initEchartsResize();
});

// ========================
// COMPONENT INITIALIZERS
// ========================

// Password Toggle
function initPasswordToggle() {
  const toggleBtn = select('#togglePassword');
  const passwordInput = select('#password');
  
  if (toggleBtn && passwordInput) {
    on('click', '#togglePassword', function() {
      const icon = this.querySelector("i");
      passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
      icon.classList.toggle("bi-eye");
      icon.classList.toggle("bi-eye-slash");
    });
  }
}

// Error Modal
function initErrorModal() {
  const errorModal = select('#errorModal');
  if (errorModal) {
    new bootstrap.Modal(errorModal).show();
    setTimeout(() => errorModal.hide(), 3000);
  }
}

// Sidebar
function initSidebar() {
  on('click', '.toggle-sidebar-btn', () => {
    select('body').classList.toggle('toggle-sidebar');
  });
}

// Navbar Scroll
function initNavbarScroll() {
  let navbarlinks = select('#navbar .scrollto', true);
  if (navbarlinks.length) {
    const navbarlinksActive = () => {
      let position = window.scrollY + 200;
      navbarlinks.forEach(navbarlink => {
        if (!navbarlink.hash) return;
        let section = select(navbarlink.hash);
        if (!section) return;
        navbarlink.classList.toggle('active', 
          position >= section.offsetTop && 
          position <= (section.offsetTop + section.offsetHeight)
        );
      });
    };
    window.addEventListener('load', navbarlinksActive);
    onscroll(document, navbarlinksActive);
  }
}

// Header Scroll
function initHeaderScroll() {
  const selectHeader = select('#header');
  if (selectHeader) {
    const headerScrolled = () => {
      selectHeader.classList.toggle('header-scrolled', window.scrollY > 100);
    };
    window.addEventListener('load', headerScrolled);
    onscroll(document, headerScrolled);
  }
}

// Back to Top
function initBackToTop() {
  const backtotop = select('.back-to-top');
  if (backtotop) {
    const toggleBacktotop = () => {
      backtotop.classList.toggle('active', window.scrollY > 100);
    };
    window.addEventListener('load', toggleBacktotop);
    onscroll(document, toggleBacktotop);
  }
}

// Tooltips
function initTooltips() {
  const tooltipTriggerList = [].slice.call(select('[data-bs-toggle="tooltip"]', true));
  tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
}

// Editors
function initEditors() {
  // Quill Editors
  if (select('.quill-editor-default')) new Quill('.quill-editor-default', { theme: 'snow' });
  if (select('.quill-editor-bubble')) new Quill('.quill-editor-bubble', { theme: 'bubble' });
  
  // TinyMCE Editor
  if (select('textarea.tinymce-editor')) {
    tinymce.init({
      selector: 'textarea.tinymce-editor',
      plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
      toolbar: 'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen preview save print | insertfile image media template link anchor codesample | ltr rtl',
      toolbar_sticky: true,
      skin: window.matchMedia('(prefers-color-scheme: dark)').matches ? 'oxide-dark' : 'oxide',
      content_css: window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'default',
    });
  }
}

// Form Validation
function initFormValidation() {
  const needsValidation = select('.needs-validation', true);
  needsValidation.forEach(form => {
    form.addEventListener('submit', function(event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
}

// DataTables
function initDataTables() {
  const datatables = select('.datatable', true);
  datatables.forEach(datatable => new simpleDatatables.DataTable(datatable));
}

// Charts
function initCharts() {
  if (typeof Chart === 'undefined') return;

  // Line Chart
  const lineChart = select('#lineChart');
  if (lineChart) {
    new Chart(lineChart, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
          label: 'Memorandum',
          data: [12, 19, 14, 20, 16, 18, 22, 21, 23, 25, 28, 30],
          borderColor: '#2E7D32',
          backgroundColor: 'rgba(46, 125, 50, 0.2)',
          tension: 0.4
        }]
      },
      options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
  }

  // Bar Chart
  const barChart = select('#barChart');
  if (barChart) {
    new Chart(barChart, {
      type: 'bar',
      data: {
        labels: ['Memorandum', 'Client Requirement', 'Resolution', 'Plan', 'Letter'],
        datasets: [{
          label: 'Files Archived',
          data: [2027, 9531, 1977, 850, 202],
          backgroundColor: [
            'rgba(46, 125, 50, 0.7)',
            'rgba(255, 193, 7, 0.7)',
            'rgba(33, 150, 243, 0.7)',
            'rgba(156, 39, 176, 0.7)',
            'rgba(96, 125, 139, 0.7)'
          ],
          borderWidth: 1
        }]
      },
      options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
  }
}

// ECharts Resize
function initEchartsResize() {
  const mainContainer = select('#main');
  if (mainContainer) {
    setTimeout(() => {
      new ResizeObserver(() => {
        select('.echart', true).forEach(chart => {
          echarts.getInstanceByDom(chart)?.resize();
        });
      }).observe(mainContainer);
    }, 200);
  }
}

/**
 * Toggle .header-scrolled class to #header when page is scrolled
 */
const toggleSidebarBtn = document.querySelector('.toggle-sidebar-btn');
if (toggleSidebarBtn) {
  toggleSidebarBtn.addEventListener('click', function(e) {
    e.preventDefault();
    document.body.classList.toggle('toggle-sidebar');
    
    // Store the state in localStorage
    if (document.body.classList.contains('toggle-sidebar')) {
      localStorage.setItem('sidebarState', 'collapsed');
    } else {
      localStorage.setItem('sidebarState', 'expanded');
    }
  });
  
  // Check for saved state on page load
  const sidebarState = localStorage.getItem('sidebarState');
  if (sidebarState === 'collapsed') {
    document.body.classList.add('toggle-sidebar');
  }
}

