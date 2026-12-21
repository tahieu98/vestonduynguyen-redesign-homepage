(() => {
const $ = (s,c=document)=>c.querySelector(s);
const $$ = (s,c=document)=>[...c.querySelectorAll(s)];
function selectButton(button, group, attribute = "aria-pressed") {
  group.forEach((item) => {
    const selected = item === button;
    item.classList.toggle("is-selected", selected);
    item.setAttribute(attribute, String(selected));
  });
}

const hero = $(".hero");
const collectionFilters = $$(".filter");
function filterLooks(filter) {
  const selected = collectionFilters.find(
    (item) => item.dataset.filter === filter,
  );
  selectButton(selected, collectionFilters);
  $("#collection-grid").classList.toggle("focused-look", filter !== "all");
  $$("#collection-grid .collection-card").forEach((card) => {
    card.hidden = filter !== "all" && card.dataset.category !== filter;
  });
}
collectionFilters.forEach((button) =>
  button.addEventListener("click", () => filterLooks(button.dataset.filter)),
);

function enableSwiping(area, change) {
  let start;
  area.addEventListener(
    "touchstart",
    (event) => {
      start = event.touches.length === 1 ? event.touches[0] : null;
    },
    { passive: true },
  );
  area.addEventListener(
    "touchend",
    (event) => {
      if (!start) return;
      const end = event.changedTouches[0];
      const distance = end.clientX - start.clientX;
      const vertical = end.clientY - start.clientY;
      if (
        Math.abs(distance) > 48 &&
        Math.abs(distance) > Math.abs(vertical) * 1.5
      ) {
        change(distance < 0 ? 1 : -1);
      }
      start = null;
    },
    { passive: true },
  );
}
const pauseButton = $(".campaign-pause", hero || document);
if (pauseButton) {
  const slides = JSON.parse(hero.dataset.slides);
  const media = $$(".campaign-photos > *", hero);
  const heading = $("#hero-heading", hero);
  const description = $(".campaign-description", hero);
  const link = $(".campaign-link", hero);
  const linkLabel = $("span", link);
  const reducedMotion = matchMedia("(prefers-reduced-motion: reduce)");
  let paused = reducedMotion.matches;
  let inView = false;
  let current = 0;
  let timer;

  function syncPlayback() {
    clearTimeout(timer);
    pauseButton.setAttribute("aria-label", paused ? "Phát trình chiếu" : "Tạm dừng trình chiếu");
    pauseButton.dataset.paused = String(paused);
    const playing = inView && !document.hidden && !paused;
    media.forEach((item, index) => {
      if (item.tagName !== "VIDEO") return;
      if (playing && index === current) item.play().catch(() => {});
      else item.pause();
    });
    if (playing && slides.length > 1) timer = setTimeout(advance, 6500);
  }

  function advance() {
    current = (current + 1) % slides.length;
    const slide = slides[current];
    media.forEach((item, index) => {
      item.classList.toggle("is-current", index === current);
      item.setAttribute("aria-hidden", String(index !== current));
    });
    heading.textContent = slide.title;
    description.textContent = slide.body;
    linkLabel.textContent = slide.label;
    link.href = slide.url;
    link.hidden = !slide.url || !slide.label;
    syncPlayback();
  }

  pauseButton.hidden = false;
  pauseButton.addEventListener("click", () => {
    paused = !paused;
    syncPlayback();
  });
  link.addEventListener("focus", () => {
    paused = true;
    syncPlayback();
  });
  reducedMotion.addEventListener("change", (event) => {
    if (event.matches) paused = true;
    syncPlayback();
  });
  document.addEventListener("visibilitychange", syncPlayback);
  new IntersectionObserver(([entry]) => {
    inView = entry.isIntersecting;
    syncPlayback();
  }).observe(hero);
  syncPlayback();
}
const processSteps = $$(".process-step");
const processDetail = $("#process-detail");
processSteps.forEach((button) =>
  button.addEventListener("click", () => {
    const process = button.dataset;
    const collapse = button.getAttribute("aria-expanded") === "true";
    processDetail.hidden = collapse;
    selectButton(collapse ? null : button, processSteps, "aria-expanded");
    processSteps.forEach(
      (step) =>
        (step.lastElementChild.textContent =
          step === button && !collapse ? "−" : "+"),
    );
    button.after(processDetail);
    processDetail.textContent = process.detail;
    $("#process-image").src = process.src;
    $("#process-image").alt = process.alt;
  }),
);

const swatches = $$(".swatch");
swatches.forEach((button) =>
  button.addEventListener("click", () => {
    selectButton(button, swatches);
    const fabric = JSON.parse(button.dataset.option);
    const image = $("#fabric-image");
    image.src = $("img",button).src;
    image.alt = fabric.alt;
    $("#fabric-code").textContent = fabric.code;
    $("#fabric-name").textContent = fabric.name;
    $("#fabric-description").textContent = fabric.detail;
    $("#fabric-tags").replaceChildren(
      ...fabric.tags.map((tag) => {
        const span = document.createElement("span");
        span.textContent = tag;
        return span;
      }),
    );
    $("#fabric-link").href = fabric.link;
    $("#fabric-link").hidden = !fabric.link;
  }),
);

const reviewList = $("#review-list");
if (reviewList) {
const reviewCards = $$(".review-card", reviewList);
const reviewPages = $(".review-pages");
const reviewStatus = $("#review-status");
let reviewIndex = 0;
let reviewStride;
let visibleReviews;

function showReview(index) {
  const count = reviewPages.childElementCount;
  reviewIndex = (index + count) % count;
  reviewList.scrollTo({ left: reviewIndex * reviewStride });
}

function syncReviewPosition() {
  const pages = [...reviewPages.children];
  const offset = Math.round(reviewList.scrollLeft / reviewStride);
  const current = Math.max(0, Math.min(offset, pages.length - 1));
  if (!("onscrollend" in reviewList)) reviewIndex = current;
  if (pages[current].getAttribute("aria-pressed") === "true") return;
  selectButton(pages[current], pages);
  const names = reviewCards
    .slice(current, current + visibleReviews)
    .map((card) => $("h3", card).textContent);
  reviewStatus.textContent = "Đánh giá của " + names.join(" và ");
}

function layoutReviews() {
  if (!reviewCards.length) { $(".reviews").hidden = true; return; }
  reviewStride =
    reviewCards[0].getBoundingClientRect().width +
    parseFloat(getComputedStyle(reviewList).columnGap);
  if (!reviewStride || !reviewList.clientWidth) return;
  visibleReviews = Math.min(reviewCards.length, Math.round(reviewList.clientWidth / reviewStride));
  reviewPages.hidden = visibleReviews === reviewCards.length;
  const count = reviewCards.length - visibleReviews + 1;
  if (reviewPages.childElementCount !== count) {
    reviewPages.replaceChildren(
      ...reviewCards.slice(0, count).map((card, index) => {
        const button = document.createElement("button");
        button.type = "button";
        button.setAttribute("aria-controls", reviewList.id);
        button.setAttribute(
          "aria-label",
          "Xem đánh giá từ " + $("h3", card).textContent,
        );
        button.addEventListener("click", () => showReview(index));
        return button;
      }),
    );
  }
  reviewIndex = Math.min(reviewIndex, count - 1);
  reviewList.scrollTo({
    left: reviewIndex * reviewStride,
    behavior: "instant",
  });
  syncReviewPosition();
}

reviewList.addEventListener("scroll", syncReviewPosition);
reviewList.addEventListener("scrollend", () => {
  reviewIndex = Math.round(reviewList.scrollLeft / reviewStride);
});
$(".reviews").addEventListener("keydown", (event) => {
  if (event.altKey || event.ctrlKey || event.metaKey) return;
  if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
  event.preventDefault();
  const step = event.key === "ArrowLeft" ? -1 : 1;
  if (event.target.matches(".review-photo")) {
    const current = reviewCards.indexOf(event.target.closest(".review-card"));
    const next = (current + step + reviewCards.length) % reviewCards.length;
    $(".review-photo", reviewCards[next]).focus();
    return;
  }
  showReview(reviewIndex + step);
  if (reviewPages.contains(event.target)) {
    reviewPages.children[reviewIndex].focus({ preventScroll: true });
  }
});
layoutReviews();
new ResizeObserver(layoutReviews).observe(reviewList);
}

const gallery = $("#gallery-dialog");
let galleryItems;
const galleryPhoto = $("img", gallery);
let photoIndex = 0;

function displayPhoto(index) {
  photoIndex = (index + galleryItems.length) % galleryItems.length;
  const trigger = galleryItems[photoIndex];
  const original = $("img", trigger);
  galleryPhoto.src = trigger.dataset.full || original.src;
  galleryPhoto.alt = original.alt;
  $("#photo-caption").textContent = original.alt;
}
for (const photos of [$$("[data-gallery]"), $$(".review-photo")]) {
  photos.forEach((button, i) =>
    button.addEventListener("click", () => {
      galleryItems = photos;
      displayPhoto(i);
      gallery.showModal();
    }),
  );
}
$$("[data-photo]").forEach((button) =>
  button.addEventListener("click", () =>
    displayPhoto(photoIndex + Number(button.dataset.photo)),
  ),
);
gallery.addEventListener("keydown", (event) => {
  if (event.key === "ArrowLeft") displayPhoto(photoIndex - 1);
  if (event.key === "ArrowRight") displayPhoto(photoIndex + 1);
});
enableSwiping(galleryPhoto, (direction) =>
  displayPhoto(photoIndex + direction),
);


})();
