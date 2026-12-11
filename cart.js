const cartItemsContainer = document.getElementById("cartItems");
const cartTotalElement = document.getElementById("cartTotal");
const checkoutButton = document.getElementById("checkoutButton");

function getCart() {
    return JSON.parse(localStorage.getItem("cart")) || [];
}

function displayCart() {
    const cart = getCart();
    cartItemsContainer.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        cartItemsContainer.innerHTML = "<p>Your cart is empty.</p>";
        cartTotalElement.textContent = "0.00";
        checkoutButton.disabled = true;
        return;
    }

    checkoutButton.disabled = false;

    cart.forEach((product, index) => {
        const itemTotal = Number(product.price) * Number(product.quantity);
        total += itemTotal;

        const item = document.createElement("div");
        item.className = "cart-item";

        const details = document.createElement("div");
        const name = document.createElement("h3");
        name.textContent = product.name;

        const size = document.createElement("p");
        size.textContent = product.size === "One Size" ? "One Size" : "Size: " + product.size;
        if (product.size === "One Size") size.style.display = "none";

        const color = document.createElement("p");
        color.textContent = "Color: " + product.color;

        const quantity = document.createElement("p");
        quantity.textContent = "Quantity: " + product.quantity;

        const price = document.createElement("p");
        price.textContent = "Price: EGP " + itemTotal.toFixed(2);

        details.append(name, size, color, quantity, price);

        const controls = document.createElement("div");
        controls.className = "cart-controls";

        const decrease = document.createElement("button");
        decrease.textContent = "-";
        decrease.addEventListener("click", () => updateQuantity(index, -1));

        const increase = document.createElement("button");
        increase.textContent = "+";
        increase.addEventListener("click", () => updateQuantity(index, 1));

        const remove = document.createElement("button");
        remove.textContent = "Remove";
        remove.addEventListener("click", () => removeProduct(index));

        controls.append(decrease, increase, remove);
        item.append(details, controls);
        cartItemsContainer.appendChild(item);
    });

    cartTotalElement.textContent = total.toFixed(2);
}

function updateQuantity(index, change) {
    const cart = getCart();
    if (!cart[index]) return;

    cart[index].quantity += change;

    if (cart[index].quantity < 1) cart[index].quantity = 1;
    if (cart[index].quantity > 10) cart[index].quantity = 10;

    localStorage.setItem("cart", JSON.stringify(cart));
    displayCart();
}

function removeProduct(index) {
    const cart = getCart();
    cart.splice(index, 1);
    localStorage.setItem("cart", JSON.stringify(cart));
    displayCart();
}

checkoutButton.addEventListener("click", function () {
    if (getCart().length === 0) {
        alert("Your cart is empty.");
        return;
    }
    window.location.href = "checkout.html";
});

displayCart();
