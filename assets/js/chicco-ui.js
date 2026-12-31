// Chicco UI JS — v23
(function () {
  const apiUrl = (path) => {
    const inCustomer = window.location.pathname.includes('/customer/');
    return (inCustomer ? '../api/' : 'api/') + path;
  };

  async function postAction(payload) {
    const res = await fetch(apiUrl('cart_action.php'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });
    return res.json();
  }

  function updateHeaderBadges(data) {
    if (typeof data.cart_count === 'number') {
      document.querySelectorAll('[data-cart-count]').forEach((el) => {
        el.textContent = data.cart_count;
      });
    }
  }

  // Tabs on storefront
  document.querySelectorAll('.tab-btn[data-tab]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;
      document.querySelectorAll('.tab-btn[data-tab]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      document.querySelectorAll('#storefront-products .product-card').forEach((card) => {
        const match = target === 'all' || card.dataset.tab === target;
        card.style.display = match ? '' : 'none';
      });
    });
  });

  // Swatch image switchers
  document.querySelectorAll('.swatch-pill[data-img]').forEach((pill) => {
    pill.addEventListener('click', (e) => {
      e.preventDefault();
      const card = pill.closest('.product-card');
      if (!card) return;
      card.querySelectorAll('.swatch-pill').forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      const img = card.querySelector('.card-img-wrap img');
      if (img && pill.dataset.img) img.src = pill.dataset.img;
      card.dataset.variant = pill.dataset.label || card.dataset.variant;
    });
  });

  // Add to cart
  document.addEventListener('click', async (e) => {
    const addBtn = e.target.closest('[data-add-cart]');
    if (addBtn) {
      const pid = addBtn.dataset.addCart;
      const card = addBtn.closest('.product-card');
      const variant = card ? card.dataset.variant : (document.getElementById('pdp-variant')?.value || 'Standard');
      const qty = parseInt(document.getElementById('pdp-qty')?.value || '1', 10) || 1;
      const data = await postAction({ action: 'add', id: pid, qty, variant });
      updateHeaderBadges(data);
      if (addBtn.dataset.redirect) {
        window.location.href = addBtn.dataset.redirect;
      } else {
        const prev = addBtn.textContent;
        addBtn.textContent = 'Added ✓';
        setTimeout(() => { addBtn.textContent = prev; }, 1100);
      }
      return;
    }

    // Wishlist toggle
    const wishBtn = e.target.closest('[data-wishlist]');
    if (wishBtn) {
      e.preventDefault();
      try {
        const data = await postAction({ action: 'wishlist', id: wishBtn.dataset.wishlist });
        wishBtn.classList.toggle('active', !!data.wishlisted);
        if (typeof data.wishlist_count === 'number') {
          document.querySelectorAll('[data-wishlist-count]').forEach((el) => {
            el.textContent = data.wishlist_count;
          });
        }
      } catch (err) {
        wishBtn.classList.toggle('active');
        console.warn('[ChiccoUI] Wishlist toggle fallback:', err);
      }
      return;
    }

    // Quick view modal
    const qvBtn = e.target.closest('[data-quickview]');
    if (qvBtn) {
      const modal = document.getElementById('quickview-modal');
      if (!modal) return;
      const payload = JSON.parse(qvBtn.dataset.quickview || '{}');
      modal.querySelector('[data-qv-title]').textContent = payload.title || '';
      modal.querySelector('[data-qv-desc]').textContent = payload.desc || '';
      modal.querySelector('[data-qv-img]').src = payload.image || '';
      modal.querySelector('[data-qv-link]').href = 'product.php?id=' + encodeURIComponent(payload.id || 'p1');
      modal.classList.add('open');
    }

    if (e.target.matches('[data-close-modal]') || e.target.id === 'quickview-modal') {
      document.getElementById('quickview-modal')?.classList.remove('open');
    }
  });

  // PDP thumbnail switcher
  document.querySelectorAll('.pdp-thumb').forEach((thumb) => {
    thumb.addEventListener('click', () => {
      document.querySelectorAll('.pdp-thumb').forEach((t) => t.classList.remove('active'));
      thumb.classList.add('active');
      const mainImg = document.getElementById('pdp-main-img');
      if (mainImg) mainImg.src = thumb.src;
    });
  });

  // Checkout choice tiles
  document.querySelectorAll('.choice-tile input[type="radio"]').forEach((radio) => {
    radio.addEventListener('change', () => {
      const group = radio.name;
      document.querySelectorAll(`input[name="${group}"]`).forEach((r) => {
        r.closest('.choice-tile')?.classList.remove('selected');
      });
      radio.closest('.choice-tile')?.classList.add('selected');
    });
  });
})();


(function () {
  const slider = document.querySelector('[data-hero-slider]');
  if (!slider) return;
  const track = slider.querySelector('.hero-slides');
  const slides = Array.from(slider.querySelectorAll('.hero-slide'));
  const dots = Array.from(slider.querySelectorAll('.slider-dot'));
  if (!track || !slides.length) return;

  let index = 0;
  let timer = null;
  let touchStartX = 0;

  const setSlide = (nextIdx) => {
    index = (nextIdx + slides.length) % slides.length;
    track.style.transform = `translate3d(-${index * 100}%, 0, 0)`;
    dots.forEach((dot, i) => dot.classList.toggle('active', i === index));
  };

  const restartAuto = () => {
    clearInterval(timer);
    timer = setInterval(() => setSlide(index + 1), 5000);
  };

  slider.querySelector('.slider-arrow.prev')?.addEventListener('click', () => {
    setSlide(index - 1);
    restartAuto();
  });
  slider.querySelector('.slider-arrow.next')?.addEventListener('click', () => {
    setSlide(index + 1);
    restartAuto();
  });
  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      setSlide(i);
      restartAuto();
    });
  });

  track.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].clientX;
  }, { passive: true });
  track.addEventListener('touchend', (e) => {
    const dx = e.changedTouches[0].clientX - touchStartX;
    if (Math.abs(dx) > 40) {
      setSlide(index + (dx < 0 ? 1 : -1));
      restartAuto();
    }
  }, { passive: true });

  window.addEventListener('resize', () => setSlide(index));
  setSlide(0);
  restartAuto();
})();


(function () {
  const starLabels = { 1: 'Poor', 2: 'Fair', 3: 'Good', 4: 'Very Good', 5: 'Excellent' };

  document.querySelectorAll('[data-star-picker]').forEach((picker) => {
    const input = picker.querySelector('[data-rating-input]');
    const buttons = Array.from(picker.querySelectorAll('[data-star-val]'));
    const card = picker.closest('[data-purchase-card]');
    const textarea = card ? card.querySelector('[data-review-textarea]') : null;

    const paint = (val, isHover = false) => {
      buttons.forEach((btn) => {
        const s = parseInt(btn.dataset.starVal || '5', 10);
        const cap = btn.querySelector('.star-picker-caption');
        btn.classList.toggle('active', s <= val);
        btn.classList.toggle('hover', isHover && s <= val);
        if (cap) cap.textContent = s === val ? (starLabels[s] || '') : '';
      });
    };

    const currentVal = parseInt(input?.value || '5', 10) || 5;
    paint(currentVal, false);

    buttons.forEach((btn) => {
      const val = parseInt(btn.dataset.starVal || '5', 10);
      btn.addEventListener('mouseenter', () => paint(val, true));
      btn.addEventListener('mouseleave', () => {
        const activeVal = parseInt(input?.value || '5', 10) || 5;
        paint(activeVal, false);
      });
      btn.addEventListener('click', () => {
        if (input) input.value = String(val);
        paint(val, false);
        if (textarea) {
          textarea.placeholder = `You have rated them ${val} stars - Can you tell us why?`;
        }
      });
    });
  });

  document.querySelectorAll('[data-toggle-purchase]').forEach((hdr) => {
    hdr.addEventListener('click', () => {
      const card = hdr.closest('[data-purchase-card]');
      if (card) card.classList.toggle('collapsed');
    });
  });
})();


(function () {
  document.querySelectorAll('[data-star-picker] [data-rating-fallback]').forEach((el) => el.remove());
})();
