const productButtons = document.querySelectorAll(".product-card button");

productButtons.forEach(button => {
    button.addEventListener("click", function() {
        const productName = this.parentElement.querySelector("h3").textContent;
        alert("You selected: " + productName);
    });
});