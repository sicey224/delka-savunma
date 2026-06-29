document.addEventListener("DOMContentLoaded", function () {
  const style = document.createElement("style");
  style.textContent = `
    .menu a {
      padding: 8px 12px;
      border-radius: 10px;
      border: 1px solid transparent;
      transition: 0.2s;
    }

    .menu a:hover {
      color: var(--blue);
      border-color: var(--line);
      background: var(--soft, #EAF2FF);
    }

    .menu a.active {
      color: var(--blue);
      border-color: var(--blue);
      background: var(--soft, #EAF2FF);
    }
  `;
  document.head.appendChild(style);

  const menuLinks = document.querySelectorAll(".menu a");
  if (!menuLinks.length) return;

  const currentPage = window.location.pathname.split("/").pop() || "index.html";

  function normalizePage(page) {
    if (!page || page === "/") return "index.html";
    return page.split("?")[0].split("#")[0];
  }

  function clearActiveLinks() {
    menuLinks.forEach((link) => link.classList.remove("active"));
  }

  function setActiveByPage() {
    clearActiveLinks();

    let matched = false;

    menuLinks.forEach((link) => {
      const href = link.getAttribute("href");
      if (!href) return;

      if (href.startsWith("#")) return;

      const linkPage = normalizePage(href);
      const pageNow = normalizePage(currentPage);

      if (linkPage === pageNow) {
        link.classList.add("active");
        matched = true;
      }
    });

    if (!matched && currentPage === "") {
      const homeLink = document.querySelector('.menu a[href="index.html"]');
      if (homeLink) homeLink.classList.add("active");
    }
  }

  function setActiveByHash() {
    const hash = window.location.hash;
    if (!hash) return false;

    const hashLink = document.querySelector(`.menu a[href="${hash}"]`);
    if (hashLink) {
      clearActiveLinks();
      hashLink.classList.add("active");
      return true;
    }

    return false;
  }

  function setActiveByVisibleSection() {
    const sectionLinks = Array.from(menuLinks).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });

    if (!sectionLinks.length) return;

    let activeSection = null;

    sectionLinks.forEach((link) => {
      const section = document.querySelector(link.getAttribute("href"));
      if (!section) return;

      const rect = section.getBoundingClientRect();

      if (rect.top <= 130 && rect.bottom >= 130) {
        activeSection = link;
      }
    });

    if (activeSection) {
      clearActiveLinks();
      activeSection.classList.add("active");
    }
  }

  setActiveByPage();
  setActiveByHash();
  setActiveByVisibleSection();

  window.addEventListener("hashchange", function () {
    if (!setActiveByHash()) {
      setActiveByPage();
    }
  });

  window.addEventListener("scroll", function () {
    setActiveByVisibleSection();
  });
});
