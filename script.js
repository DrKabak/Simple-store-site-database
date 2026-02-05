let cart = [];

function openForm(type) {
    if (type === 'login') {
        document.getElementById('login-form').style.display = 'block';
    } else if (type === 'cart') {
        document.getElementById('cart-form').style.display = 'block';
        updateCart();
    }
}

function closeForm() {
    document.querySelectorAll('.form-popup').forEach(form => form.style.display = 'none');
}

function addToCart(product, price) {
    cart.push({ product, price });
    alert(product + " sepete eklendi!");
}

function updateCart() {
    const cartItems = document.getElementById('cart-items');
    cartItems.innerHTML = '';
    cart.forEach(item => {
        const li = document.createElement('li');
        li.textContent = `${item.product} - ${item.price}₺`;
        cartItems.appendChild(li);
    });
}