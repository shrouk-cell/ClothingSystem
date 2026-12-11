const form = document.getElementById("customCheckoutForm");
const params = new URLSearchParams(window.location.search);
const customOrderId = Number(params.get("custom_order_id"));
if (!Number.isInteger(customOrderId) || customOrderId <= 0) {
    form.innerHTML = "<p>Custom order reference is missing. Please submit your design again.</p>";
}
form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (!Number.isInteger(customOrderId) || customOrderId <= 0) return;
    const button = document.getElementById("confirmCustomOrder");
    button.disabled = true;
    button.textContent = "Submitting...";
    const payload = {
        custom_order_id: customOrderId,
        customer_name: document.getElementById("customerName").value.trim(),
        customer_email: document.getElementById("customerEmail").value.trim(),
        customer_phone: document.getElementById("customerPhone").value.trim(),
        shipping_address: document.getElementById("customerAddress").value.trim(),
        customer_city: document.getElementById("customerCity").value.trim(),
        payment_method: document.getElementById("paymentMethod").value
    };
    try {
        const response = await fetch("api/submit_custom_order_details.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(payload)
        });
        const result = await response.json();
        if (!result.success) throw new Error(result.message || "Unable to submit your order.");
        window.location.href = "custom-order-success.html?custom_order_id=" + customOrderId;
    } catch (error) {
        alert(error.message || "Unable to connect to the server.");
        button.disabled = false;
        button.textContent = "Submit Custom Order";
    }
});