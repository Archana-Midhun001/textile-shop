document.addEventListener('click', async (event) => {
  const swatch = event.target.closest('[data-variant-swatch]');
  if (swatch) {
    const card = swatch.closest('.product-card');
    if (!card) return;

    card.querySelectorAll('[data-variant-swatch]').forEach((btn) => {
      const active = btn === swatch;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    const hiddenVariant = card.querySelector('[data-selected-variant]');
    if (hiddenVariant) hiddenVariant.value = swatch.dataset.variantId || '0';

    const rawPrice = Number(swatch.dataset.price || 0);
    const discountPct = Number(card.dataset.discountPct || 0);
    const finalPrice = rawPrice * (1 - discountPct / 100);

    const priceEl = card.querySelector('[data-price-final]');
    if (priceEl) priceEl.textContent = finalPrice.toFixed(2);
    return;
  }

  const wishBtn = event.target.closest('[data-wishlist-toggle]');
  if (wishBtn) {
    const productId = wishBtn.dataset.productId;
    const variantId = wishBtn.dataset.variantId || '';
    const csrf = wishBtn.dataset.csrf || '';
    if (!productId) return;

    const body = new URLSearchParams({
      csrf_token: csrf,
      action: 'toggle',
      product_id: productId,
      variant_id: variantId,
      ajax: '1',
    });

    try {
      const res = await fetch('/textile-shop/customer/actions/wishlist_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body,
      });
      if (res.status === 401) {
        window.location.href = '/textile-shop/login.php';
        return;
      }
      const data = await res.json();
      if (data && typeof data.saved === 'boolean') {
        wishBtn.classList.toggle('is-saved', data.saved);
        wishBtn.setAttribute('aria-pressed', data.saved ? 'true' : 'false');
        const countEl = document.getElementById('wishlistCount');
        if (countEl && typeof data.count === 'number') countEl.textContent = String(data.count);
      }
    } catch (_) {
      // Fallback to non-AJAX navigation if needed
    }
  }
});
