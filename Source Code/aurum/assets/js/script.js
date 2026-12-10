let cart = [];

(function() {
    try {
        var stored = JSON.parse(localStorage.getItem('aurum_cart') || '[]');
        var bad = stored.some(function(i) {
            return !i.id || isNaN(parseFloat(i.price));
        });
        if (!Array.isArray(stored) || bad) {
            localStorage.removeItem('aurum_cart');
        } else {
            cart = stored;
        }
    } catch(e) {
        localStorage.removeItem('aurum_cart');
    }
})();

function saveCart() {
    localStorage.setItem('aurum_cart', JSON.stringify(cart));
    updateBadge();
}

function updateBadge() {
    var total = cart.reduce(function(sum, item) {
        return sum + (parseInt(item.qty) || 0);
    }, 0);
    var b1 = document.getElementById('cart-count');
    var b2 = document.getElementById('cart-count-desktop');
    if (b1) b1.innerText = total;
    if (b2) b2.innerText = total;
}

function addToCart(id, name, price, image) {
    id    = parseInt(id);
    price = parseFloat(price);
    if (!id || isNaN(price)) return;

    var found = cart.find(function(i) { return i.id === id; });
    if (found) {
        found.qty = (found.qty || 1) + 1;
    } else {
        cart.push({
            id:    id,
            name:  String(name),
            price: price,
            image: String(image || ''),
            qty:   1
        });
    }
    saveCart();
    showToast(name + ' added to bag!');
}

function showToast(msg) {
    var old = document.getElementById('aurum-toast');
    if (old) old.remove();
    var t = document.createElement('div');
    t.id = 'aurum-toast';
    t.innerText = msg;
    t.style.cssText = 'position:fixed;bottom:30px;right:30px;background:#b8860b;color:#fff;padding:12px 24px;border-radius:30px;z-index:9999;font-size:13px;font-family:Montserrat,sans-serif;font-weight:600;letter-spacing:.5px;box-shadow:0 6px 20px rgba(0,0,0,0.18);';
    document.body.appendChild(t);
    setTimeout(function() { t.remove(); }, 2500);
}

function changeCartQty(id, delta) {
    id = parseInt(id);
    var item = cart.find(function(i) { return i.id === id; });
    if (!item) return;
    item.qty = (item.qty || 1) + delta;
    if (item.qty <= 0) cart = cart.filter(function(i) { return i.id !== id; });
    saveCart();
    renderCart();
}

function removeFromCart(id) {
    id = parseInt(id);
    cart = cart.filter(function(i) { return i.id !== id; });
    saveCart();
    renderCart();
}

function renderCart() {
    var container = document.getElementById('cart-items');
    if (!container) return;

    if (cart.length === 0) {
        container.innerHTML = '<div style="text-align:center;padding:48px 0;">'
            + '<i class="fa-solid fa-bag-shopping" style="font-size:3rem;color:#ddd;"></i>'
            + '<p style="font-family:Montserrat,sans-serif;color:#aaa;margin:16px 0 0;font-size:0.88rem;">Your bag is empty.</p>'
            + '<button class="btn btn-gold mt-3 px-5" onclick="showPage(\'shop\')">Shop Now</button>'
            + '</div>';
        document.getElementById('cart-total').innerText = 'PKR 0';
        return;
    }

    var totalUSD = 0;
    var html = '';

    cart.forEach(function(item) {
        var id      = parseInt(item.id);
        var name    = String(item.name || '');
        var price   = parseFloat(item.price) || 0;
        var qty     = parseInt(item.qty) || 1;
        var image   = String(item.image || '');
        var linePKR = Math.round(price * 278 * qty);
        var unitPKR = Math.round(price * 278);
        totalUSD   += price * qty;

        var imgTag = image
            ? '<img src="' + image + '" alt="' + name + '" style="width:72px;height:72px;object-fit:cover;border-radius:12px;flex-shrink:0;border:1px solid #f0ece5;">'
            : '<div style="width:72px;height:72px;border-radius:12px;background:#f5f0ea;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fa-solid fa-bag-shopping" style="color:#ccc;font-size:1.3rem;"></i></div>';

        html += '<div style="display:flex;align-items:center;gap:14px;padding:16px 0;border-bottom:1px solid #f5f2ee;">'
            + imgTag
            + '<div style="flex:1;min-width:0;">'
            +   '<div style="font-family:Montserrat,sans-serif;font-weight:600;font-size:0.88rem;color:#1a1a1a;margin-bottom:3px;">' + name + '</div>'
            +   '<div style="font-size:0.75rem;color:#b8860b;font-weight:700;font-family:Montserrat,sans-serif;">PKR ' + unitPKR.toLocaleString() + ' / item</div>'
            + '</div>'
            + '<div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">'
            +   '<button onclick="changeCartQty(' + id + ',-1)" style="width:28px;height:28px;border-radius:50%;border:1.5px solid #ddd;background:white;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;line-height:1;">−</button>'
            +   '<span style="font-weight:700;min-width:22px;text-align:center;font-family:Montserrat,sans-serif;">' + qty + '</span>'
            +   '<button onclick="changeCartQty(' + id + ',1)" style="width:28px;height:28px;border-radius:50%;border:1.5px solid #ddd;background:white;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;line-height:1;">+</button>'
            +   '<div style="min-width:100px;text-align:right;font-family:Montserrat,sans-serif;font-weight:700;font-size:0.88rem;color:#1a1a1a;">PKR ' + linePKR.toLocaleString() + '</div>'
            +   '<button onclick="removeFromCart(' + id + ')" style="background:none;border:none;color:#ccc;cursor:pointer;padding:4px 6px;font-size:0.9rem;" title="Remove"><i class="fa fa-trash-can"></i></button>'
            + '</div>'
            + '</div>';
    });

    container.innerHTML = html;
    document.getElementById('cart-total').innerText = 'PKR ' + Math.round(totalUSD * 278).toLocaleString();
}

function showPage(page) {
    document.querySelectorAll('.page-content').forEach(function(p) {
        p.style.display = 'none';
    });
    var target = document.getElementById(page + '-page');
    if (target) target.style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
    if (page === 'cart') renderCart();
    var nav = document.getElementById('mainNav');
    if (nav && nav.classList.contains('show')) nav.classList.remove('show');
}

function setActiveFilter(btn) {
    document.querySelectorAll('.filter-btn').forEach(function(b) {
        b.classList.remove('active-filter');
    });
    btn.classList.add('active-filter');
}

var currentFilter = 'all';

function filterCategory(category) {
    currentFilter = category;
    showPage('shop');
    document.querySelectorAll('.product-card').forEach(function(card) {
        var cat = card.getAttribute('data-category');
        card.style.display = (category === 'all' || cat === category) ? 'block' : 'none';
    });
    document.querySelectorAll('.filter-btn').forEach(function(btn) {
        var t = btn.textContent.trim();
        btn.classList.toggle('active-filter', t === 'All' ? category === 'all' : t === category);
    });
}

function searchProducts() {
    var inputEl = document.getElementById('searchInput');
    if (!inputEl) return;
    var input = inputEl.value.toLowerCase().trim();
    var shopPage = document.getElementById('shop-page');
    if (shopPage && shopPage.style.display !== 'block') {
        currentFilter = 'all';
    }
    showPage('shop');

    document.querySelectorAll('.product-card').forEach(function(card) {
        var title = card.querySelector('h5').innerText.toLowerCase();
        var desc  = card.querySelector('p').innerText.toLowerCase();
        var cat   = card.getAttribute('data-category');
        var matchText = input === '' || title.includes(input) || desc.includes(input);
        var matchCat  = currentFilter === 'all' || cat === currentFilter;
        card.style.display = (matchText && matchCat) ? 'block' : 'none';
    });
}

function goToCheckout() {
    if (!cart || cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    window.location.href = 'checkout.php';
}

function submitNewsletter() {
    var input = document.getElementById('newsletterEmail');
    if (!input) return;
    var email = input.value.trim();
    if (!email) {
        showToast('Please enter your Gmail address.');
        return;
    }
    if (email.toLowerCase().includes('gmail')) {
        input.value = '';
        showPage('home');
    } else {
        showToast('Please enter a Gmail address.');
    }
}
