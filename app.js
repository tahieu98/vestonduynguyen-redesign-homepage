const official = "https://www.vestonduynguyen.com";
const $ = (selector, container = document) => container.querySelector(selector);
const $$ = (selector, container = document) => [
  ...container.querySelectorAll(selector),
];

function selectButton(button, group, attribute = "aria-pressed") {
  group.forEach((item) => {
    const selected = item === button;
    item.classList.toggle("is-selected", selected);
    item.setAttribute(attribute, String(selected));
  });
}

const menuToggle = $(".menu-toggle");
const navigation = $("#navigation");
const header = $(".site-header");
const mobileContact = $(".mobile-cta");
const hero = $(".hero");

function updateHeader() {
  header.classList.toggle("is-solid", window.scrollY > 50);
  mobileContact.hidden =
    window.scrollY < hero.offsetHeight - header.offsetHeight;
}
window.addEventListener("scroll", updateHeader, { passive: true });
window.addEventListener("resize", updateHeader);
updateHeader();

menuToggle.addEventListener("click", () => {
  navigation.showModal();
  menuToggle.setAttribute("aria-expanded", "true");
});
navigation.addEventListener("close", () =>
  menuToggle.setAttribute("aria-expanded", "false"),
);
$$("a", navigation).forEach((link) =>
  link.addEventListener("click", () => navigation.close()),
);

const collectionFilters = $$(".filter");
function filterLooks(filter) {
  const selected = collectionFilters.find(
    (item) => item.dataset.filter === filter,
  );
  selectButton(selected, collectionFilters);
  $("#collection-grid").classList.toggle("focused-look", filter !== "all");
  $$(".collection-card").forEach((card) => {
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
const slides = [
  {
    line: $("#hero-heading span:first-child").textContent,
    secondLine: $("#hero-heading span:last-child").textContent,
    description: $(".campaign-description").textContent.trim(),
    action: $(".campaign-link span").textContent,
    link: "#collections",
    filter: "all",
  },
  {
    line: "Dấu ấn",
    secondLine: "ngày cưới",
    description:
      "Chọn phom vest, màu vải và kiểu ve áo hài hòa với váy cưới và không gian buổi lễ.",
    action: "Khám phá vest cưới",
    link: "#collections",
    filter: "wedding",
  },
  {
    line: "Linen",
    secondLine: "mùa hạ",
    description:
      "Khám phá chất linen nhẹ, thoáng và cách phối sơ mi với quần âu cho những ngày nắng.",
    action: "Khám phá chất liệu",
    link: "#fabrics",
  },
];
const campaignPhotos = $$(".campaign-photos img");
const slideButtons = $$(".segments button");
const campaignLink = $(".campaign-link");
let slideIndex = 0;

function showSlide(index) {
  if (index === slideIndex) return;
  slideIndex = (index + slides.length) % slides.length;
  const current = slides[slideIndex];
  campaignPhotos.forEach((photo, i) => {
    photo.classList.toggle("is-current", i === slideIndex);
    photo.setAttribute("aria-hidden", String(i !== slideIndex));
  });
  selectButton(slideButtons[slideIndex], slideButtons);
  $("#slide-number").textContent = String(slideIndex + 1).padStart(2, "0");
  $("#hero-heading span:first-child").textContent = current.line;
  $("#hero-heading span:last-child").textContent = current.secondLine;
  $(".campaign-description").textContent = current.description;
  $("span", campaignLink).textContent = current.action;
  campaignLink.href = current.link;
  if (!matchMedia("(prefers-reduced-motion: reduce)").matches) {
    $(".hero-content").animate(
      [
        { opacity: 0, transform: "translateY(9px)" },
        { opacity: 1, transform: "translateY(0)" },
      ],
      { duration: 450, easing: "ease-out" },
    );
  }
}
function changeSlide(direction) {
  showSlide(slideIndex + direction);
}
slideButtons.forEach((button, i) =>
  button.addEventListener("click", () => showSlide(i)),
);
$$("[data-slide]").forEach((button) =>
  button.addEventListener("click", () =>
    changeSlide(Number(button.dataset.slide)),
  ),
);
enableSwiping(hero, changeSlide);
document.addEventListener("keydown", (event) => {
  if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
  if (event.altKey || event.ctrlKey || event.metaKey) return;
  const readingHero =
    event.target === document.body && window.scrollY < hero.offsetHeight / 2;
  if (hero.contains(event.target) || readingHero) {
    changeSlide(event.key === "ArrowLeft" ? -1 : 1);
  }
});
campaignLink.addEventListener("click", () => {
  const current = slides[slideIndex];
  if (current.filter) filterLooks(current.filter);
  else $('[data-fabric="linen"]').click();
});
const processes = [
  {
    image: "cutting.webp",
    alt: $("#process-image").alt,
    detail: $("#process-detail").textContent.trim(),
  },
  {
    image: "measure.webp",
    alt: "Khách hàng thử độ vừa vặn của tay áo vest",
    detail:
      "Người thợ ghi lại số đo, độ xuôi của vai và tư thế tự nhiên để xác định chiều dài áo, độ ôm ở eo và khoảng cử động ở lưng.",
  },
  {
    image: "finish.webp",
    alt: "Khách hàng Duy Nguyễn trong những bộ vest đã hoàn thiện",
    detail:
      "Trong buổi thử, bạn hãy ngồi xuống, bước đi và cử động tay. Người thợ sẽ chỉnh lại những chỗ còn căng hoặc thừa vải trước khi hoàn thiện.",
  },
];

const processSteps = $$(".process-step");
const processDetail = $("#process-detail");
processSteps.forEach((button) =>
  button.addEventListener("click", () => {
    const process = processes[Number(button.dataset.step)];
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
    $("#process-image").src = `assets/${process.image}`;
    $("#process-image").alt = process.alt;
  }),
);

const fabricOptions = {
  wool: {
    name: "Tuytsi / Wool",
    image: "wool.webp",
    code: "ICONIC · 132505",
    alt: "Mẫu vải wool blend Iconic 132505",
    detail:
      "Bề mặt thanh lịch, giữ phom tốt, thích hợp cho bộ vest công sở và những dịp trang trọng.",
    tags: ["Công sở", "Trang trọng"],
    link: "/vai-phu-kien-vai/tuytsi-wool",
  },
  linen: {
    name: "Wool / Linen",
    image: "linen.webp",
    code: "MEDICI · 6102101",
    alt: "Mẫu vải wool linen blend Medici xanh lá 6102101",
    detail:
      "Những bề mặt mộc mạc và sắc màu nhẹ nhàng gợi cảm giác thoáng đãng cho trang phục mùa hè.",
    tags: ["Mùa hè", "Thường ngày"],
    link: "/vai-phu-kien-vai/linen",
  },
  bamboo: {
    name: "Vải sợi tre",
    image: "bamboo.webp",
    code: "SP3004-2",
    alt: "Mẫu vải sơ mi sợi tre màu xanh SP3004-2",
    detail:
      "Chất liệu sơ mi mang cảm giác nhẹ nhàng, phù hợp để phối cùng quần âu trong những ngày làm việc.",
    tags: ["Sơ mi", "Mặc hàng ngày"],
    link: "/vai-phu-kien-vai/vai-so-mi",
  },
  denim: {
    name: "Kaki / Denim",
    image: "denim.webp",
    code: "NHC32",
    alt: "Mẫu vải denim màu đen đậm NHC32",
    detail:
      "Bề mặt chắc chắn, dễ kết hợp với những lựa chọn may đo mang tinh thần smart casual.",
    tags: ["Smart casual", "Quần nam"],
    link: "/vai-phu-kien-vai/kaki-denim",
  },
  tweed: {
    name: "Dạ / Tweed",
    image: "tweed.webp",
    code: "NHD71",
    alt: "Mẫu vải dạ ép đen trắng xương cá NHD71",
    detail:
      "Kết cấu nổi bật và sắc độ cổ điển, tạo điểm nhấn cho áo khoác hay trang phục vào những ngày se lạnh.",
    tags: ["Mùa lạnh", "Áo khoác"],
    link: "/vai-phu-kien-vai/datweed",
  },
};
const swatches = $$(".swatch");
swatches.forEach((button) =>
  button.addEventListener("click", () => {
    selectButton(button, swatches);
    const fabric = fabricOptions[button.dataset.fabric];
    const image = $("#fabric-image");
    image.src = `assets/${fabric.image}`;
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
    $("#fabric-link").href = official + fabric.link;
  }),
);

const reviews = [
  {
    name: "Hoàng Anh Vũ",
    quote:
      "Chất lượng dịch vụ và sản phẩm tốt. Có dịch vụ may đo tận nơi rất phù hợp với người bận rộn.",
  },
  {
    name: "Tuấn Nam Vũ",
    quote:
      "Rất hài lòng về dịch vụ tư vấn. Hy vọng sẽ có dịp quay lại Hà Nội để may đo thêm",
  },
  {
    name: "Khiêm Nguyễn",
    quote:
      "Tôi đã may ở đây được 7 năm kể từ bộ vest mặc cưới. Lần này kỉ niệm ngày cưới, tôi đã may cả cho các bé nữa, rất hài lòng vì được tùy chỉnh thiết kế theo yêu cầu. Cảm ơn Dunnio!",
  },
];
let reviewIndex = 0;
$$("[data-review]").forEach((button) =>
  button.addEventListener("click", () => {
    reviewIndex =
      (reviewIndex + Number(button.dataset.review) + reviews.length) %
      reviews.length;
    $("#review-quote").textContent = reviews[reviewIndex].quote;
    $("#review-author").textContent = reviews[reviewIndex].name;
    $("#review-counter").textContent = `${reviewIndex + 1} / ${reviews.length}`;
  }),
);

const locations = {
  hanoi: [
    {
      name: "483 Nguyễn Khang",
      address: "Cầu Giấy, Hà Nội",
      hours: "09:00 – 19:00",
      image: "studio.webp",
    },
    {
      name: "224A Lê Duẩn",
      address: "Văn Miếu, Hà Nội",
      hours: "11:00 – 19:00",
      image: "studio-le-duan.webp",
    },
    {
      name: "488 Nguyễn Trãi",
      address: "Thanh Xuân, Hà Nội",
      hours: "10:00 – 20:00",
      image: "studio-nguyen-trai.webp",
    },
    {
      name: "161 Trần Đăng Ninh",
      address: "Cầu Giấy, Hà Nội",
      hours: "10:00 – 20:00",
      image: "studio-tran-dang-ninh.webp",
    },
    {
      name: "139 Nghi Tàm",
      address: "Tây Hồ, Hà Nội",
      hours: "10:00 – 20:00",
      image: "studio-nghi-tam.webp",
    },
  ],
  hcm: [
    {
      name: "236 Hồ Văn Huê",
      address: "Phú Nhuận, TP. Hồ Chí Minh",
      hours: "10:00 – 20:00 (nghỉ thứ Ba)",
      image: "studio-hcm.webp",
    },
  ],
};
const cityTabs = $$(".city-tab");
const branchSelect = $("#branch-select");
const bookingBranch = $("#booking-branch");
const branchValue = (location) => `${location.name}, ${location.address}`;
let selectedCity = "hanoi";
let selectedBranch = locations.hanoi[0];
bookingBranch.add(new Option("Chọn sau", "Chọn sau"));
Object.values(locations)
  .flat()
  .forEach((location) =>
    bookingBranch.add(new Option(branchValue(location), branchValue(location))),
  );
function updateBranch() {
  selectedBranch = locations[selectedCity][Number(branchSelect.value)];
  $("#branch-name").textContent = selectedBranch.name;
  $("#branch-address").textContent = selectedBranch.address;
  $("#branch-hours").textContent = selectedBranch.hours;
  $("#branch-map").href =
    `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(branchValue(selectedBranch))}`;
  const showroomImage = $("#showroom-image");
  showroomImage.src = `assets/${selectedBranch.image}`;
  showroomImage.alt = `Showroom Dunnio Tailor tại ${selectedBranch.name}`;
}
function showCity(city) {
  selectedCity = city;
  branchSelect.replaceChildren(
    ...locations[city].map(
      (location, index) => new Option(location.name, String(index)),
    ),
  );
  updateBranch();
}
cityTabs.forEach((button) =>
  button.addEventListener("click", () => {
    selectButton(button, cityTabs);
    showCity(button.dataset.city);
  }),
);
branchSelect.addEventListener("change", updateBranch);
showCity("hanoi");

const bookingDialog = $("#booking-dialog");
const bookingForm = $("#booking-form");
const bookingResult = $("#booking-result");
const bookingDate = $("#booking-date");
function setEarliestDate() {
  const today = new Date();
  bookingDate.min = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, "0")}-${String(today.getDate()).padStart(2, "0")}`;
}
function editBooking() {
  bookingForm.hidden = false;
  bookingResult.hidden = true;
}
$$("[data-book]").forEach((button) =>
  button.addEventListener("click", () => {
    if (navigation.open) navigation.close();
    editBooking();
    if (button.hasAttribute("data-current-branch"))
      bookingBranch.value = branchValue(selectedBranch);
    setEarliestDate();
    bookingDialog.showModal();
  }),
);
bookingForm.addEventListener("submit", (event) => {
  event.preventDefault();
  if (!bookingForm.reportValidity()) return;
  const data = new FormData(bookingForm);
  const message = [
    "Xin chào Dunnio Tailor, tôi muốn đặt lịch tư vấn may đo.",
    `Họ tên: ${data.get("name")}`,
    `Số điện thoại: ${data.get("phone")}`,
    `Dịch vụ: ${data.get("service")}`,
    `Showroom: ${data.get("branch")}`,
    `Ngày dự kiến: ${data.get("date") || "Trao đổi sau"}`,
    `Lời nhắn: ${data.get("message") || ""}`,
  ].join("\n");
  $("#booking-email").href =
    `mailto:Dunniotailor@gmail.com?subject=${encodeURIComponent("Đặt lịch tư vấn may đo")}&body=${encodeURIComponent(message)}`;
  bookingForm.hidden = true;
  bookingResult.hidden = false;
  $("#booking-email").focus();
});
$("#edit-booking").addEventListener("click", () => {
  editBooking();
  bookingForm.elements.name.focus();
});

const searchItems = [
  ["Vest nam / Vest công sở", "/san-pham-may-do/vest-nam"],
  ["Vest cưới & tuxedo", "/san-pham-may-do/vest-cuoi"],
  ["Sơ mi nam", "/san-pham-may-do/so-mi-nam"],
  ["Quần âu nam", "/san-pham-may-do/quan-nam"],
  ["Áo polo & thun", "/san-pham-may-do/ao-polothun"],
  ["Áo khoác ngoài", "/san-pham-may-do/ao-khoac-ngoai"],
  ["Tuytsi / Wool", "/vai-phu-kien-vai/tuytsi-wool"],
  ["Vải linen", "/vai-phu-kien-vai/linen"],
  ["Vải sơ mi sợi tre", "/vai-phu-kien-vai/vai-so-mi"],
  ["Thiết kế vest 3D", "/man/custom-suits/configure/style"],
  ["May đồng phục", "/dong-phuc"],
  ["Hệ thống cửa hàng", "/lien-he/he-thong-cua-hang-may-do"],
  ["Báo giá dịch vụ may đo", "/bao-gia-dich-vu-may-do"],
  ["Bộ sưu tập", "/bo-suu-tap"],
  ["Khuyến mãi & ưu đãi", "/su-kien"],
];
const searchDialog = $("#search-dialog");
const searchInput = $("#search-input");
const searchResults = $("#search-results");
const normalize = (value) =>
  value
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .replace(/đ/g, "d");
function renderSearch() {
  const words = normalize(searchInput.value.trim())
    .split(/\s+/)
    .filter(Boolean);
  const results = searchItems
    .filter(([name]) => words.every((word) => normalize(name).includes(word)))
    .slice(0, 7);
  if (!results.length) {
    const item = document.createElement("li");
    item.textContent =
      "Không có gợi ý phù hợp. Bạn có thể tìm trên website chính thức.";
    searchResults.replaceChildren(item);
    return;
  }
  searchResults.replaceChildren(
    ...results.map(([name, path]) => {
      const item = document.createElement("li");
      const link = document.createElement("a");
      link.href = official + path;
      link.textContent = name;
      const arrow = document.createElement("span");
      arrow.textContent = "↗";
      arrow.setAttribute("aria-hidden", "true");
      link.append(arrow);
      item.append(link);
      return item;
    }),
  );
}
searchInput.addEventListener("input", renderSearch);
$$("[data-search]").forEach((button) =>
  button.addEventListener("click", () => {
    if (navigation.open) navigation.close();
    renderSearch();
    searchDialog.showModal();
    searchInput.focus();
  }),
);
const gallery = $("#gallery-dialog");
const galleryItems = $$("[data-gallery]");
const galleryPhoto = $("img", gallery);
let photoIndex = 0;

function displayPhoto(index) {
  photoIndex = (index + galleryItems.length) % galleryItems.length;
  const original = $("img", galleryItems[photoIndex]);
  galleryPhoto.src = original.src;
  galleryPhoto.alt = original.alt;
  $("#photo-caption").textContent = original.alt;
}
galleryItems.forEach((button, i) =>
  button.addEventListener("click", () => {
    displayPhoto(i);
    gallery.showModal();
  }),
);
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

$$("[data-close]").forEach((button) =>
  button.addEventListener("click", () => button.closest("dialog").close()),
);
$$("dialog").forEach((dialog) => {
  dialog.addEventListener("click", (event) => {
    if (event.target === dialog) dialog.close();
  });
  dialog.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      event.preventDefault();
      dialog.close();
    }
  });
});
