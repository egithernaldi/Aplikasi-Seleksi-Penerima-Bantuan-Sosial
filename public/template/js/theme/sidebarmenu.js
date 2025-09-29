
// Fungsi untuk menemukan elemen yang cocok dengan URL
function findMatchingElement() {
  var currentUrl = window.location.href;
  var anchors = document.querySelectorAll("#sidebarnav a");
  for (var i = 0; i < anchors.length; i++) {
    if (anchors[i].href === currentUrl) {
      return anchors[i];
    }
  }
  return null; // Return null if no matching element is found
}

// Menandai link aktif berdasarkan URL
var elements = findMatchingElement();
if (elements) {
  elements.classList.add("active");
}

// Menambahkan class 'in' untuk submenu yang terbuka
document.querySelectorAll("ul#sidebarnav ul li a.active").forEach(function (link) {
  link.closest("ul").classList.add("in");
  link.closest("ul").parentElement.classList.add("selected");
});

// Menambahkan event listener untuk sidebar menu
document.querySelectorAll("#sidebarnav a").forEach(function (link) {
  link.addEventListener("click", function (e) {
    const isActive = this.classList.contains("active");
    const parentUl = this.closest("ul");

    if (!isActive) {
      // Sembunyikan menu yang terbuka dan hapus kelas lainnya
      parentUl.querySelectorAll("ul").forEach(function (submenu) {
        submenu.classList.remove("in");
      });
      parentUl.querySelectorAll("a").forEach(function (navLink) {
        navLink.classList.remove("active");
      });

      // Buka menu yang baru dan tambahkan kelas 'active'
      const submenu = this.nextElementSibling;
      if (submenu) {
        submenu.classList.add("in");
      }

      this.classList.add("active");
    } else {
      this.classList.remove("active");
      parentUl.classList.remove("active");
      const submenu = this.nextElementSibling;
      if (submenu) {
        submenu.classList.remove("in");
      }
    }
  });
});

// Script untuk menyimpan dan mengembalikan posisi scroll di sidebar
document.addEventListener("DOMContentLoaded", function () {
  const sidebarContainer = document.querySelector("#sidebarScroll");

  if (!sidebarContainer) return;

  // Tunggu hingga SimpleBar menginisialisasi kontennya
  const waitForSimplebar = setInterval(() => {
    const simplebarWrapper = sidebarContainer.querySelector('.simplebar-content-wrapper');

    if (simplebarWrapper) {
      // Mengembalikan posisi scroll jika ada yang tersimpan
      const savedScroll = localStorage.getItem("sidebar-scroll");
      if (savedScroll !== null) {
        simplebarWrapper.scrollTop = parseInt(savedScroll, 10);
      }

      // Simpan posisi scroll saat sebelum halaman di-unload
      window.addEventListener("beforeunload", () => {
        localStorage.setItem("sidebar-scroll", simplebarWrapper.scrollTop);
      });

      clearInterval(waitForSimplebar);
    }
  }, 100); // Cek setiap 100ms
});
