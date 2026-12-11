const checkoutForm = document.getElementById("checkoutForm");
const checkoutItems = document.getElementById("checkoutItems");
const checkoutTotal = document.getElementById("checkoutTotal");

function getCart() {
    return JSON.parse(localStorage.getItem("cart")) || [];
}

function displayOrderSummary() {
    const cart = getCart();
    checkoutItems.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        checkoutItems.innerHTML = "<p>Your cart is empty.</p>";
        checkoutTotal.textContent = "0.00";
        checkoutForm.querySelector('button[type="submit"]').disabled = true;
        return;
    }

    checkoutForm.querySelector('button[type="submit"]').disabled = false;

    cart.forEach(product => {
        const itemTotal = Number(product.price) * Number(product.quantity);
        total += itemTotal;

        const item = document.createElement("div");
        item.className = "checkout-item";

        const name = document.createElement("h3");
        name.textContent = product.name;

        const details = document.createElement("p");
        details.textContent = `${product.size} / ${product.color} / Qty: ${product.quantity}`;

        const price = document.createElement("strong");
        price.textContent = "EGP " + itemTotal.toFixed(2);

        item.append(name, details, price);
        checkoutItems.appendChild(item);
    });

    checkoutTotal.textContent = total.toFixed(2);
}

checkoutForm.addEventListener("submit", async function(event) {
    event.preventDefault();

    const cart = getCart();
    if (cart.length === 0) {
        alert("Your cart is empty.");
        return;
    }

    const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
    if (!paymentMethod) {
        alert("Please select a payment method.");
        return;
    }

    const payload = {
        customer: {
            name: document.getElementById("customerName").value.trim(),
            email: document.getElementById("customerEmail").value.trim(),
            phone: document.getElementById("customerPhone").value.trim(),
            address: document.getElementById("customerAddress").value.trim(),
            city: document.getElementById("customerCity").value.trim()
        },
        payment_method: paymentMethod.value,
        items: cart.map(item => ({
            product_id: Number(item.product_id),
            quantity: Number(item.quantity),
            size: item.size,
            color: item.color
        }))
    };

    try {
        const response = await fetch("api/create_order.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (!result.success) {
            alert(result.message);
            return;
        }

        localStorage.setItem("lastOrder", JSON.stringify({
            orderNumber: "ORD-" + result.data.order_id,
            customer: payload.customer,
            paymentMethod: paymentMethod.value,
            total: Number(result.data.total).toFixed(2),
            date: new Date().toLocaleString()
        }));

        localStorage.removeItem("cart");
        window.location.href = "order-success.html";
    } catch (error) {
        alert("Unable to connect to the server.");
    }
});

displayOrderSummary();
