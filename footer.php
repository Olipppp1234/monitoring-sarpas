    </div> <!-- /#main -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar + Transisi Halaman -->
    <script>
    (function () {
      document.addEventListener('DOMContentLoaded', function () {
        try {
          const sidebar = document.getElementById('sidebar');
          const main = document.getElementById('main');
          const toggleBtn = document.getElementById('toggleSidebarBtn');
          if (!sidebar || !main || !toggleBtn) return;

          if (toggleBtn._sidebarInited) return;
          toggleBtn._sidebarInited = true;

          const toggleSidebar = () => {
            const isMobile = window.innerWidth <= 768;
            sidebar.classList.toggle('active');
            if (!isMobile) main.classList.toggle('shift');
            else main.classList.remove('shift');
          };

          toggleBtn.addEventListener('click', e => {
            e.stopPropagation();
            toggleSidebar();
          }, { passive: false });

          sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function () {
              if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                main.classList.remove('shift');
              }
            });
          });

          document.addEventListener('click', e => {
            if (!sidebar.classList.contains('active')) return;
            const target = e.target;
            if (!sidebar.contains(target) && !toggleBtn.contains(target)) {
              sidebar.classList.remove('active');
              main.classList.remove('shift');
            }
          });

          document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && sidebar.classList.contains('active')) {
              sidebar.classList.remove('active');
              main.classList.remove('shift');
            }
          });

          try {
            const prev = sessionStorage.getItem('sidebarActive');
            if (prev === '1') {
              sidebar.classList.add('active');
              main.classList.add('shift');
            }
            const mo = new MutationObserver(() => {
              sessionStorage.setItem('sidebarActive', sidebar.classList.contains('active') ? '1' : '0');
            });
            mo.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
          } catch (errStorage) {}
        } catch (err) {
          console.error('Error initializing sidebar:', err);
        }
      });
    })();

    // Transisi antar halaman
    document.addEventListener("DOMContentLoaded", function () {
      const page = document.getElementById("main") || document.body;
      page.classList.add("page-transition");
      setTimeout(() => page.classList.add("show"), 50);

      document.querySelectorAll('a[href]').forEach(link => {
        link.addEventListener('click', function (e) {
          const href = this.getAttribute('href');
          if (!href || href.startsWith('#') || href.startsWith('javascript:') || this.hasAttribute('target')) return;

          e.preventDefault();
          page.classList.remove("show");
          setTimeout(() => window.location.href = href, 400);
        });
      });
    });
    </script>

  </body>
</html>
