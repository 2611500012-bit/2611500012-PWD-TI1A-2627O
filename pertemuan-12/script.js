// Navigasi responsif.
const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");

if (navToggle && navMenu) {
  navToggle.addEventListener("click", () => {
    const isOpen = navMenu.classList.toggle("nav-open");
    navToggle.setAttribute("aria-expanded", String(isOpen));
    navToggle.setAttribute(
      "aria-label",
      isOpen ? "Tutup navigasi" : "Buka navigasi",
    );
  });
}

// Validasi formulir Kontak.
// Selector menggunakan atribut/class, bukan ID formulir tertentu,
// sehingga formulir lain dapat ditambahkan dengan ID yang berbeda.
const contactForms = document.querySelectorAll(
  'form[data-validation="contact"]',
);

contactForms.forEach((contactForm) => {
  const formFeedback = contactForm.querySelector("[data-form-feedback]");

  const ambilInput = (nama) => contactForm.elements.namedItem(nama);

  contactForm.addEventListener("submit", (event) => {
    // Mencegah pengiriman otomatis sebelum seluruh validasi selesai.
    event.preventDefault();

    const namaInput = ambilInput("nama");
    const emailInput = ambilInput("email");
    const semesterInput = ambilInput("semester");
    const tanggalInput = ambilInput("tanggal");
    const prodiInput = ambilInput("prodi");
    const pesanInput = ambilInput("pesan");
    const jenisPesan = contactForm.querySelector(
      'input[name="jenis_pesan"]:checked',
    );
    const topikDipilih = contactForm.querySelectorAll(
      'input[name="minat[]"]:checked',
    );

    const nama = namaInput.value.trim();
    const email = emailInput.value.trim();
    const semester = Number(semesterInput.value);
    const tanggal = tanggalInput.value;
    const prodi = prodiInput.value;
    const pesan = pesanInput.value.trim();

    const tampilkanKesalahan = (pesanKesalahan) => {
      if (formFeedback) {
        formFeedback.textContent = pesanKesalahan;
        formFeedback.className = "form-feedback-error";
      }
    };

    if (formFeedback) {
      formFeedback.textContent = "";
      formFeedback.className = "form-feedback";
    }

    if (nama.length < 3 || nama.length > 50) {
      tampilkanKesalahan("Nama lengkap harus diisi 3 sampai 50 karakter.");
      return;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      tampilkanKesalahan("Masukkan alamat email yang valid.");
      return;
    }

    if (
      semesterInput.value.trim() === "" ||
      !Number.isInteger(semester) ||
      semester < 1 ||
      semester > 14
    ) {
      tampilkanKesalahan("Semester harus diisi dengan angka 1 sampai 14.");
      return;
    }

    if (tanggal === "") {
      tampilkanKesalahan("Tanggal kunjungan harus diisi.");
      return;
    }

    if (!jenisPesan) {
      tampilkanKesalahan("Pilih jenis pesan.");
      return;
    }

    if (topikDipilih.length === 0) {
      tampilkanKesalahan("Pilih minimal satu topik yang diminati.");
      return;
    }

    if (prodi === "") {
      tampilkanKesalahan("Pilih program studi.");
      return;
    }

    if (pesan.length === 0 || pesan.length > 300) {
      tampilkanKesalahan("Pesan harus diisi dan maksimal 300 karakter.");
      return;
    }

    // Mengirim formulir setelah seluruh validasi JavaScript berhasil.
    // HTMLFormElement.submit() tidak memicu event submit kembali.
    contactForm.submit();
  });

  contactForm.addEventListener("reset", () => {
    if (formFeedback) {
      formFeedback.textContent = "";
      formFeedback.className = "form-feedback";
    }
  });

  contactForm.addEventListener("input", () => {
    if (formFeedback) {
      formFeedback.textContent = "";
      formFeedback.className = "form-feedback";
    }
  });
});

// =========================================================================
// EFEK VISUAL TAMBAHAN (Aman & tidak mengubah struktur/validasi tugas)
// =========================================================================
function inisialisasiEfekVisual() {
  // 0. Bungkus foto profil (#home img) ke dalam Avatar Orbit + Badge ATMA LUHUR + 3D Tilt
  const fotoProfil = document.querySelector("#home img");
  if (fotoProfil && fotoProfil.parentNode && !fotoProfil.closest(".avatar-showcase")) {
    const wrapper = document.createElement("div");
    wrapper.className = "avatar-showcase";
    Object.assign(wrapper.style, {
      position: "relative",
      width: "230px",
      height: "230px",
      margin: "18px auto 36px auto",
      display: "flex",
      alignItems: "center",
      justifyContent: "center",
      transformStyle: "preserve-3d",
      transition: "transform 0.2s ease-out",
    });

    const badge = document.createElement("span");
    badge.className = "avatar-badge";
    badge.textContent = "★ ATMA LUHUR ★";
    Object.assign(badge.style, {
      position: "absolute",
      bottom: "-14px",
      left: "50%",
      transform: "translateX(-50%) translateZ(30px)",
      background: "linear-gradient(135deg, #00264d 0%, #0284c7 100%)",
      color: "#ffffff",
      fontSize: "12px",
      fontWeight: "800",
      letterSpacing: "1.5px",
      padding: "6px 18px",
      borderRadius: "999px",
      border: "2px solid #e0f2fe",
      boxShadow: "0 4px 12px rgba(0, 38, 77, 0.35)",
      whiteSpace: "nowrap",
      zIndex: "25",
      pointerEvents: "none",
    });

    fotoProfil.parentNode.insertBefore(wrapper, fotoProfil);
    wrapper.appendChild(fotoProfil);
    wrapper.appendChild(badge);

    wrapper.addEventListener("mousemove", (e) => {
      const rect = wrapper.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      wrapper.style.transform = `perspective(500px) rotateY(${x * 16}deg) rotateX(${-y * 16}deg)`;
    });

    wrapper.addEventListener("mouseleave", () => {
      wrapper.style.transform = "perspective(500px) rotateY(0deg) rotateX(0deg)";
    });
  }

  // 1. Efek Interactive Particle Network di latar belakang
  const particleCanvas = document.createElement("canvas");
  Object.assign(particleCanvas.style, {
    position: "fixed",
    top: "0",
    left: "0",
    width: "100%",
    height: "100%",
    pointerEvents: "none",
    zIndex: "0",
  });
  document.body.prepend(particleCanvas);

  ["header", "main", "footer"].forEach((selector) => {
    const el = document.querySelector(selector);
    if (el) {
      el.style.position = "relative";
      el.style.zIndex = "1";
    }
  });

  const ctx = particleCanvas.getContext("2d");
  if (ctx) {
    let width = (particleCanvas.width = window.innerWidth);
    let height = (particleCanvas.height = window.innerHeight);

    const mouse = { x: null, y: null, radius: 130 };

    window.addEventListener("mousemove", (e) => {
      mouse.x = e.clientX;
      mouse.y = e.clientY;
    });

    window.addEventListener("mouseout", () => {
      mouse.x = null;
      mouse.y = null;
    });

    window.addEventListener("resize", () => {
      width = particleCanvas.width = window.innerWidth;
      height = particleCanvas.height = window.innerHeight;
    });

    const jumlahPartikel = Math.min(55, Math.floor((width * height) / 22000));
    const particles = Array.from({ length: jumlahPartikel }, () => ({
      x: Math.random() * width,
      y: Math.random() * height,
      vx: (Math.random() - 0.5) * 0.7,
      vy: (Math.random() - 0.5) * 0.7,
      radius: Math.random() * 2.2 + 1.2,
    }));

    const animasikanPartikel = () => {
      ctx.clearRect(0, 0, width, height);

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0 || p.x > width) p.vx *= -1;
        if (p.y < 0 || p.y > height) p.vy *= -1;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fillStyle = "rgba(2, 132, 199, 0.35)";
        ctx.fill();

        for (let j = i + 1; j < particles.length; j++) {
          const p2 = particles[j];
          const dx = p.x - p2.x;
          const dy = p.y - p2.y;
          const jarak = Math.hypot(dx, dy);

          if (jarak < 120) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(p2.x, p2.y);
            ctx.strokeStyle = `rgba(2, 132, 199, ${(1 - jarak / 120) * 0.22})`;
            ctx.lineWidth = 1;
            ctx.stroke();
          }
        }

        if (mouse.x !== null && mouse.y !== null) {
          const dxMouse = p.x - mouse.x;
          const dyMouse = p.y - mouse.y;
          const jarakMouse = Math.hypot(dxMouse, dyMouse);

          if (jarakMouse < mouse.radius) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(mouse.x, mouse.y);
            ctx.strokeStyle = `rgba(56, 189, 248, ${(1 - jarakMouse / mouse.radius) * 0.45})`;
            ctx.lineWidth = 1.2;
            ctx.stroke();
          }
        }
      }

      requestAnimationFrame(animasikanPartikel);
    };

    animasikanPartikel();
  }

  // 1B. Efek Click Particle Burst (Percikan partikel saat klik di mana saja)
  const clickCanvas = document.createElement("canvas");
  Object.assign(clickCanvas.style, {
    position: "fixed",
    top: "0",
    left: "0",
    width: "100%",
    height: "100%",
    pointerEvents: "none",
    zIndex: "998",
  });
  document.body.appendChild(clickCanvas);

  const clickCtx = clickCanvas.getContext("2d");
  if (clickCtx) {
    let cWidth = (clickCanvas.width = window.innerWidth);
    let cHeight = (clickCanvas.height = window.innerHeight);

    window.addEventListener("resize", () => {
      cWidth = clickCanvas.width = window.innerWidth;
      cHeight = clickCanvas.height = window.innerHeight;
    });

    const warnaBurst = ["#003366", "#0284c7", "#38bdf8", "#7dd3fc", "#0ea5e9"];
    let burstParticles = [];
    let isAnimatingBurst = false;

    const renderBurst = () => {
      clickCtx.clearRect(0, 0, cWidth, cHeight);

      for (let i = burstParticles.length - 1; i >= 0; i--) {
        const bp = burstParticles[i];
        bp.x += bp.vx;
        bp.y += bp.vy;
        bp.vx *= 0.94;
        bp.vy *= 0.94;
        bp.vy += 0.08; // efek gravitasi ringan
        bp.alpha -= bp.decay;
        bp.size *= 0.97;

        if (bp.alpha <= 0) {
          burstParticles.splice(i, 1);
          continue;
        }

        clickCtx.save();
        clickCtx.globalAlpha = bp.alpha;
        clickCtx.beginPath();
        clickCtx.arc(bp.x, bp.y, bp.size, 0, Math.PI * 2);
        clickCtx.fillStyle = bp.color;
        clickCtx.fill();
        clickCtx.restore();
      }

      if (burstParticles.length > 0) {
        requestAnimationFrame(renderBurst);
      } else {
        isAnimatingBurst = false;
      }
    };

    document.addEventListener("click", (e) => {
      const jumlahPercikan = 18;
      for (let i = 0; i < jumlahPercikan; i++) {
        const sudut = (Math.PI * 2 * i) / jumlahPercikan + (Math.random() - 0.5) * 0.4;
        const kecepatan = Math.random() * 4.5 + 2;
        burstParticles.push({
          x: e.clientX,
          y: e.clientY,
          vx: Math.cos(sudut) * kecepatan,
          vy: Math.sin(sudut) * kecepatan,
          size: Math.random() * 3.5 + 2,
          color: warnaBurst[Math.floor(Math.random() * warnaBurst.length)],
          alpha: 1,
          decay: Math.random() * 0.025 + 0.025,
        });
      }

      if (!isAnimatingBurst) {
        isAnimatingBurst = true;
        renderBurst();
      }
    });
  }

  // 2. Efek Typewriter halus pada judul Selamat Datang (#home h2)
  const homeHeading = document.querySelector("#home h2");
  if (homeHeading) {
    const teksAsli = homeHeading.textContent.trim();
    homeHeading.textContent = "";
    let indeks = 0;

    const ketikTeks = () => {
      if (indeks < teksAsli.length) {
        homeHeading.textContent += teksAsli.charAt(indeks);
        indeks++;
        setTimeout(ketikTeks, 55);
      }
    };
    ketikTeks();
  }

  // 3. Penghitung karakter real-time untuk kolom Pesan (#pesan)
  const pesanTextarea = document.getElementById("pesan");
  if (pesanTextarea) {
    const maxKarakter = Number(pesanTextarea.getAttribute("maxlength")) || 300;
    const counterEl = document.createElement("small");
    counterEl.style.display = "block";
    counterEl.style.textAlign = "right";
    counterEl.style.marginTop = "4px";
    counterEl.style.fontSize = "12.5px";
    counterEl.style.color = "#64748b";
    counterEl.style.transition = "color 0.2s ease";

    const perbaruiCounter = () => {
      const panjang = pesanTextarea.value.length;
      counterEl.textContent = `${panjang} / ${maxKarakter} karakter`;
      if (panjang >= maxKarakter - 20) {
        counterEl.style.color = "#dc2626";
        counterEl.style.fontWeight = "600";
      } else {
        counterEl.style.color = "#64748b";
        counterEl.style.fontWeight = "normal";
      }
    };

    pesanTextarea.insertAdjacentElement("afterend", counterEl);
    perbaruiCounter();
    pesanTextarea.addEventListener("input", perbaruiCounter);

    const formInduk = pesanTextarea.closest("form");
    if (formInduk) {
      formInduk.addEventListener("reset", () => {
        setTimeout(perbaruiCounter, 10);
      });
    }
  }

  // 4. Tombol Scroll-to-Top mengambang di pojok kanan bawah
  const scrollTopBtn = document.createElement("button");
  scrollTopBtn.type = "button";
  scrollTopBtn.textContent = "↑";
  scrollTopBtn.setAttribute("aria-label", "Kembali ke atas");
  Object.assign(scrollTopBtn.style, {
    position: "fixed",
    bottom: "24px",
    right: "24px",
    width: "44px",
    height: "44px",
    borderRadius: "50%",
    border: "none",
    background: "linear-gradient(135deg, #003366 0%, #0284c7 100%)",
    color: "#ffffff",
    fontSize: "20px",
    fontWeight: "bold",
    cursor: "pointer",
    boxShadow: "0 6px 16px rgba(2, 132, 199, 0.32)",
    opacity: "0",
    visibility: "hidden",
    transform: "translateY(12px)",
    transition: "opacity 0.25s ease, transform 0.25s ease, visibility 0.25s ease",
    zIndex: "999",
  });

  document.body.appendChild(scrollTopBtn);

  window.addEventListener("scroll", () => {
    if (window.scrollY > 260) {
      scrollTopBtn.style.opacity = "1";
      scrollTopBtn.style.visibility = "visible";
      scrollTopBtn.style.transform = "translateY(0)";
    } else {
      scrollTopBtn.style.opacity = "0";
      scrollTopBtn.style.visibility = "hidden";
      scrollTopBtn.style.transform = "translateY(12px)";
    }
  });

  scrollTopBtn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  // 5. Animasi Scroll Reveal bertahap pada kartu Data Kontak
  const kartuKontak = document.querySelectorAll(".submission-result section");
  if ("IntersectionObserver" in window && kartuKontak.length > 0) {
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 },
    );

    kartuKontak.forEach((kartu, idx) => {
      kartu.style.opacity = "0";
      kartu.style.transform = "translateY(14px)";
      kartu.style.transition = `opacity 0.45s ease ${idx * 0.06}s, transform 0.45s ease ${idx * 0.06}s, box-shadow 0.25s ease, border-left-color 0.25s ease, background-color 0.25s ease`;
      observer.observe(kartu);
    });
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", inisialisasiEfekVisual);
} else {
  inisialisasiEfekVisual();
}