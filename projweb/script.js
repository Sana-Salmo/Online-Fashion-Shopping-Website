// Function to add items to Wishlist and redirect to Wishlist page
function addToWishlist(productName, price) {
    // Get existing wishlist from localStorage or create a new one
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

    // Add the new product to the wishlist
    wishlist.push({ name: productName, price: price });

    // Save updated wishlist back to localStorage
    localStorage.setItem('wishlist', JSON.stringify(wishlist));

    // Redirect to Wishlist page
    window.location.href = 'wishlist.html';
}
