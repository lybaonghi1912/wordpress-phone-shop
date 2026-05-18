(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    /* ===== 1. Badge HOT ===== */
    const cards = document.querySelectorAll('.woocommerce ul.products li.product');
    cards.forEach(function (card) {
      if (card.querySelector('.onsale')) {
        card.classList.add('is-hot');
      }
    });

    /* ===== 2. Mobile button ===== */
    if (window.innerWidth <= 600) {
      const buttons = document.querySelectorAll('.woocommerce ul.products li.product .button');
      buttons.forEach(function (btn) {
        btn.style.opacity = '1';
        btn.style.transform = 'translateY(0)';
      });
    }

    /* ===== 3. SEARCH REALTIME (Hiện kết quả nhanh bên dưới) ===== */
    let timeout;
    function triggerSearch() {
      clearTimeout(timeout);
      timeout = setTimeout(function () {
        search();
      }, 300);
    }

    const keywordInput = document.getElementById("keyword");
    const category = document.getElementById("category");
    const min = document.getElementById("min_price");
    const max = document.getElementById("max_price");
    const sort = document.getElementById("sort");

    if (keywordInput) keywordInput.addEventListener("input", triggerSearch);
    if (category) category.addEventListener("change", triggerSearch);
    if (min) min.addEventListener("input", triggerSearch);
    if (max) max.addEventListener("input", triggerSearch);
    if (sort) sort.addEventListener("change", triggerSearch);

    /* ===== 4. XỬ LÝ NÚT SEARCH (Chuyển trang về trang Shop) ===== */
    const searchBtn = document.getElementById('search-btn');
    if (searchBtn) {
      searchBtn.addEventListener('click', function () {
        const keyword = document.getElementById('keyword')?.value || "";
        const category = document.getElementById('category')?.value || "";
        const minPrice = document.getElementById('min_price')?.value || "";
        const maxPrice = document.getElementById('max_price')?.value || "";
        const sortValue = document.getElementById('sort')?.value || "";

        // Định nghĩa URL trang Shop cố định để tránh lỗi 404
        let shopUrl = window.location.origin + '/cua-hang/'; 
        let params = new URLSearchParams();

        if (keyword) params.set('s', keyword);
        if (category) params.set('product_cat', category);
        if (minPrice) params.set('min_price', minPrice);
        if (maxPrice) params.set('max_price', maxPrice);
        if (sortValue) params.set('orderby', sortValue);

        // Chuyển hướng người dùng sang trang shop kèm tham số lọc
        window.location.href = shopUrl + "?" + params.toString();
      });
    }
  });

})();

/* ===== FUNCTION SEARCH (AJAX hiển thị kết quả tại chỗ) ===== */
function search() {
  const keyword = document.getElementById("keyword")?.value || "";
  const category = document.getElementById("category")?.value || "";
  const min = document.getElementById("min_price")?.value || "";
  const max = document.getElementById("max_price")?.value || "";
  const sort = document.getElementById("sort")?.value || "";

  const result = document.getElementById("result");
  if (!result) return;

  if (keyword === "" && category === "" && min === "" && max === "") {
    result.innerHTML = "";
    return;
  }

  result.innerHTML = "<div class='loading'>🔍 Đang tìm sản phẩm...</div>";

  const url = `/wp-admin/admin-ajax.php?action=search_product&keyword=${encodeURIComponent(keyword)}&category=${category}&min=${min}&max=${max}&sort=${sort}`;

  fetch(url)
    .then(res => res.text())
    .then(data => {
      result.innerHTML = data;
    })
    .catch(() => {
      result.innerHTML = "<p style='color:red'>❌ Lỗi tải dữ liệu</p>";
    });
}