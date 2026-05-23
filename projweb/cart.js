<div class="product" id="product-1">
    <h2>Product Name</h2>
    <p>Product Description</p>
    <p>Price: $10</p>
    <button onclick="addToCart(1, 'Product Name', 10)">Add to Cart</button>
</div>



// Store cart items in local storage for simplicity
let cart = JSON.parse(localStorage.getItem('cart')) || {};

function addToCart(id, name, price) {
    if (cart[id]) {
        cart[id].quantity += 1;
    } else {
        cart[id] = { name: name, price: price, quantity: 1 };
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartDisplay();
}

function updateCartDisplay() {
    let cartItems = document.getElementById('cart-items');
    cartItems.innerHTML = '';
    for (let id in cart) {
        let item = cart[id];
        cartItems.innerHTML += `<li>${item.name} - $${item.price} x ${item.quantity}</li>`;
    }
}

function checkout() {
    fetch('/checkout', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(cart)
    }).then(response => response.json()).then(data => {
        alert(data.message);
        localStorage.removeItem('cart');
        cart = {};
        updateCartDisplay();
    });



    