// =========================================
// 1. FITUR FILTER KATEGORI
// =========================================
const tabs = document.querySelectorAll('.tab');
const cards = document.querySelectorAll('.pin-card');

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        // Hapus class active dari semua tab
        tabs.forEach(t => t.classList.remove('active'));
        // Tambahkan class active ke tab yang diklik
        tab.classList.add('active');

        const filterValue = tab.getAttribute('data-filter');

        // Saring produk
        cards.forEach(card => {
            if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                card.style.display = 'block';
                // Animasi masuk kecil
                card.style.animation = 'zoomIn 0.3s ease';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// =========================================
// 2. LOGIKA KERANJANG BELANJA (CART)
// =========================================
let cart = [];
const cartCountEl = document.getElementById('cart-count');
const cartItemsEl = document.getElementById('cart-items');
const cartTotalEl = document.getElementById('cart-total');

// Fungsi Tambah ke Keranjang
function addToCart(title, price, image) {
    // Cek apakah barang sudah ada di keranjang
    const existingItem = cart.find(item => item.title === title);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ title, price, image, quantity: 1 });
    }
    
    updateCartUI();
    showToast();
}

// Fungsi Update Tampilan Keranjang
function updateCartUI() {
    // Update Badge Angka
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCountEl.innerText = totalItems;

    // Render Item di Panel
    cartItemsEl.innerHTML = '';
    let totalPrice = 0;

    if (cart.length === 0) {
        cartItemsEl.innerHTML = '<p class="empty-cart">Keranjang masih kosong.</p>';
    } else {
        cart.forEach((item, index) => {
            totalPrice += item.price * item.quantity;
            cartItemsEl.innerHTML += `
                <div class="cart-item">
                    <img src="${item.image}" alt="${item.title}">
                    <div class="cart-item-info">
                        <h4>${item.title} (x${item.quantity})</h4>
                        <p>Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</p>
                    </div>
                    <button class="remove-item" onclick="removeFromCart(${index})">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            `;
        });
    }

    // Update Total Harga
    cartTotalEl.innerText = `Rp ${totalPrice.toLocaleString('id-ID')}`;
}

// Fungsi Hapus dari Keranjang
function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartUI();
}

// Fungsi Checkout (Simulasi)
function checkout() {
    if (cart.length === 0) {
        alert("Keranjang Anda masih kosong!");
        return;
    }
    alert("Terima kasih! Pesanan Anda berhasil dibuat. (Ini adalah simulasi checkout)");
    cart = [];
    updateCartUI();
    togglePanel('cart-panel'); // Tutup panel
}

// =========================================
// 3. BUKA/TUTUP PANEL (Navigasi Bawah)
// =========================================
function togglePanel(panelId) {
    const panel = document.getElementById(panelId);
    
    // Tutup semua panel lain terlebih dahulu
    document.querySelectorAll('.side-panel').forEach(p => {
        if (p.id !== panelId) p.classList.remove('active');
    });

    // Toggle panel yang dipilih
    panel.classList.toggle('active');
}

// =========================================
// 4. LOGIKA MODAL DETAIL PRODUK
// =========================================
let currentProduct = {};

function openProductModal(title, desc, priceStr, image) {
    document.getElementById('modal-title').innerText = title;
    document.getElementById('modal-desc').innerText = desc;
    document.getElementById('modal-price').innerText = priceStr;
    document.getElementById('modal-img').src = image;
    
    // Simpan data untuk tombol tambah di dalam modal
    // Hapus "Rp " dan titik agar jadi angka murni
    const priceNumber = parseInt(priceStr.replace(/[^0-9]/g, ''));
    currentProduct = { title, price: priceNumber, image };

    document.getElementById('product-modal').classList.add('active');
}

function closeProductModal() {
    document.getElementById('product-modal').classList.remove('active');
}

function addToCartFromModal() {
    addToCart(currentProduct.title, currentProduct.price, currentProduct.image);
    closeProductModal();
}

// Menutup modal jika klik di luar area modal
document.getElementById('product-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeProductModal();
    }
});

// =========================================
// 5. TOAST NOTIFICATION
// =========================================
function showToast() {
    const toast = document.getElementById('toast');
    toast.classList.add('show');
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 2000); // Hilang setelah 2 detik
}