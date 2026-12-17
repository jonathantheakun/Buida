// ===== 1. MANAJEMEN BOOKMARK (WISHLIST) =====
function getBookmarks() {
    return JSON.parse(localStorage.getItem('mithril_bookmarks') || '[]').map(Number);
}
function saveBookmarks(arr) {
    localStorage.setItem('mithril_bookmarks', JSON.stringify(arr));
    updateHeaderCounts();
    updateBookmarkIcons();
}

function toggleBookmark(id, event) {
    if(event) { event.preventDefault(); event.stopPropagation(); }
    let bookmarks = getBookmarks();
    if (bookmarks.includes(id)) {
        bookmarks = bookmarks.filter(b => b !== id);
    } else {
        bookmarks.push(id);
    }
    saveBookmarks(bookmarks);
    // Jika sedang mode filter bookmark, langsung refresh tampilan
    if (window.isBookmarkFilterActive) filterBookmarksView();
}

function updateBookmarkIcons() {
    const bookmarks = getBookmarks();
    document.querySelectorAll('.etsy-card').forEach(card => {
        const id = Number(card.dataset.id);
        const btn = card.querySelector('.bookmark-btn i');
        if (btn) {
            if (bookmarks.includes(id)) {
                btn.classList.remove('fa-regular');
                btn.classList.add('fa-solid', 'active-heart');
            } else {
                btn.classList.remove('fa-solid', 'active-heart');
                btn.classList.add('fa-regular');
            }
        }
    });
}

// ===== 2. FILTER BOOKMARK SAAT IKON HATI DI HEADER DIKLIK =====
window.isBookmarkFilterActive = false;
document.addEventListener('DOMContentLoaded', () => {
    updateHeaderCounts();
    updateBookmarkIcons();

    const wishlistToggle = document.getElementById('wishlist-toggle');
    if (wishlistToggle) {
        wishlistToggle.addEventListener('click', () => {
            window.isBookmarkFilterActive = !window.isBookmarkFilterActive;
            wishlistToggle.classList.toggle('active', window.isBookmarkFilterActive);
            filterBookmarksView();
        });
    }

    // Jika di halaman cart, render keranjang
    if (document.getElementById('cart-items-container')) {
        renderCartPage();
    }
});

function filterBookmarksView() {
    const bookmarks = getBookmarks();
    const cards = document.querySelectorAll('.etsy-card');
    const emptyMsg = document.getElementById('bookmark-empty-msg');
    let visibleCount = 0;

    cards.forEach(card => {
        const id = Number(card.dataset.id);
        if (window.isBookmarkFilterActive) {
            if (bookmarks.includes(id)) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        } else {
            card.style.display = 'block';
            visibleCount++;
        }
    });

    if (emptyMsg) {
        emptyMsg.style.display = (window.isBookmarkFilterActive && visibleCount === 0) ? 'block' : 'none';
    }
}

// ===== 3. MANAJEMEN KERANJANG (CART) =====
function getCart() {
    return JSON.parse(localStorage.getItem('mithril_cart') || '[]');
}
function saveCart(cart) {
    localStorage.setItem('mithril_cart', JSON.stringify(cart));
    updateHeaderCounts();
}

function updateHeaderCounts() {
    const bookmarks = getBookmarks();
    const cart = getCart();

    const wBadge = document.getElementById('wishlist-badge');
    if (wBadge) wBadge.textContent = bookmarks.length;

    const cBadge = document.getElementById('cart-count');
    if (cBadge) cBadge.textContent = cart.reduce((sum, item) => sum + item.qty, 0);
}

// Ketika klik "Beli Sekarang"
function buyNow(id, title, price, originalPrice, image) {
    let cart = getCart();
    const existing = cart.find(item => item.id === id);
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ id, title, price, original_price: originalPrice || price, image, qty: 1 });
    }
    saveCart(cart);
    window.location.href = 'cart.php';
}

// ===== 4. RENDER HALAMAN CART (CART.PHP) =====
function renderCartPage() {
    const cart = getCart();
    const container = document.getElementById('cart-items-container');
    const itemsTotalEl = document.getElementById('summary-items-total');
    const discountEl = document.getElementById('summary-discount');
    const subtotalEl = document.getElementById('summary-subtotal');

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="empty-cart-box">
                <p>Keranjang Anda masih kosong.</p>
                <a href="index.php" class="btn-checkout-etsy" style="display:inline-block; text-decoration:none;">Cari Desain Web</a>
            </div>
        `;
        itemsTotalEl.textContent = 'Rp 0';
        discountEl.textContent = '-Rp 0';
        subtotalEl.textContent = 'Rp 0';
        return;
    }

    let itemsTotal = 0;
    let subtotal = 0;
    let html = '';

    cart.forEach((item, index) => {
        const orig = parseFloat(item.original_price) || parseFloat(item.price);
        const price = parseFloat(item.price);
        const qty = item.qty;
        const itemOrigTotal = orig * qty;
        const itemPriceTotal = price * qty;
        const discPct = orig > price ? Math.round(((orig - price) / orig) * 100) : 0;

        itemsTotal += itemOrigTotal;
        subtotal += itemPriceTotal;

        html += `
        <div class="etsy-cart-card">
            <div class="cart-shop-header">
                <span class="shop-badge-icon"><i class="fa-solid fa-store"></i></span>
                <strong>Mithril Official</strong>
                <span class="shop-rating">★ 5.0 (22)</span>
                <button class="remove-item-btn" onclick="removeCartItem(${index})" title="Hapus">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
            <div class="cart-item-row">
                <img src="${item.image}" alt="${item.title}" class="cart-item-img">
                <div class="cart-item-details">
                    <h4>${item.title}</h4>
                    <span class="made-to-order"><i class="fa-solid fa-bolt"></i> Made-to-order Download</span>
                    <div class="qty-control">
                        <button onclick="changeQty(${index}, -1)">-</button>
                        <span>${qty}</span>
                        <button onclick="changeQty(${index}, 1)">+</button>
                    </div>
                </div>
                <div class="cart-item-price">
                    ${discPct > 0 ? `<span class="disc-pill">${discPct}% off</span>` : ''}
                    <div class="item-current">Rp ${itemPriceTotal.toLocaleString('id-ID')}</div>
                    ${orig > price ? `<div class="item-orig">Rp ${itemOrigTotal.toLocaleString('id-ID')}</div>` : ''}
                    <div class="item-links">
                        <a href="product.php?id=${item.id}">Edit</a>
                        <a href="#" onclick="removeCartItem(${index}); return false;">Remove</a>
                    </div>
                </div>
            </div>
        </div>`;
    });

    container.innerHTML = html;
    const discount = itemsTotal - subtotal;
    itemsTotalEl.textContent = 'Rp ' + itemsTotal.toLocaleString('id-ID');
    discountEl.textContent = '-Rp ' + discount.toLocaleString('id-ID');
    subtotalEl.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
}

function changeQty(index, delta) {
    let cart = getCart();
    cart[index].qty += delta;
    if (cart[index].qty < 1) cart.splice(index, 1);
    saveCart(cart);
    renderCartPage();
}

function removeCartItem(index) {
    let cart = getCart();
    cart.splice(index, 1);
    saveCart(cart);
    renderCartPage();
}

// ===== 5. PROSES CHECKOUT =====
function proceedToCheckout() {
    const cart = getCart();
    if (cart.length === 0) {
        alert('Keranjang Anda masih kosong!');
        return;
    }
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'checkout.php';

    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'cart_data';
    input.value = JSON.stringify(cart);

    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}