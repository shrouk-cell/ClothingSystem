const orderInformation = document.getElementById("orderInformation");
const order = JSON.parse(localStorage.getItem("lastOrder"));

if (!order) {
    orderInformation.innerHTML = "<p>No order information was found.</p>";
} else {
    const orderNumber = document.createElement("p");
    orderNumber.textContent = "Order Number: " + order.orderNumber;

    const customerName = document.createElement("p");
    customerName.textContent = "Customer: " + order.customer.name;

    const payment = document.createElement("p");
    payment.textContent = "Payment Method: " + order.paymentMethod;

    const total = document.createElement("h2");
    total.textContent = "Total: EGP " + order.total;

    const date = document.createElement("p");
    date.textContent = "Order Date: " + order.date;

    orderInformation.append(orderNumber, customerName, payment, total, date);
}
