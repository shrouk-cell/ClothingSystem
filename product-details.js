const API = "api";
const productId = new URLSearchParams(window.location.search).get("product");

const productImage = document.getElementById("productImage");
const productName = document.getElementById("productName");
const productDescription = document.getElementById("productDescription");
const productPrice = document.getElementById("productPrice");
const addToCartButton = document.getElementById("addToCartButton");
const fallbackImages = {
    1: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600",
    2: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=600",
    3: "https://images.unsplash.com/photo-1762154057377-cc9d3dd6900c?auto=format&fit=crop&w=900&q=80",
    4: "https://images.unsplash.com/photo-1547592930-4f8f4f0a6f8b?auto=format&fit=crop&w=900&q=80",
    5: "https://images.unsplash.com/photo-1560859259-fcf2b952aed8?auto=format&fit=crop&w=900&q=80",
    6: "https://images.unsplash.com/photo-1560506840-ec148e82a604?auto=format&fit=crop&w=900&q=80",
    7: "assets/images/products/baseball-cap.jpg",
    8: "assets/images/products/tote-bag.jpg"
};

async function loadProduct() {
    if (!productId) {
        showNotFound();
        return;
    }

    try {
        const response = await fetch(`${API}/product.php?id=${encodeURIComponent(productId)}`);
        const result = await response.json();

        if (!result.success) throw new Error(result.message);

        const product = result.data.product;

        document.title = `${product.product_name} - Smart Clothing`;
        productImage.src = product.image_path || fallbackImages[product.product_id] || "";
        productImage.alt = product.product_name;
        productImage.onerror = function () {
            this.onerror = null;
            this.src = fallbackImages[product.product_id] || "https://via.placeholder.com/600x500?text=Clothing";
        };
        productName.textContent = product.product_name;
        productDescription.textContent = product.description || "";
        productPrice.textContent = Number(product.price).toFixed(2);

        // Accessories (baseball cap and tote bag) are sold in one size.
        const isOneSizeProduct = [7, 8].includes(Number(product.product_id));
        const sizeSelector = document.getElementById("sizeSelector");
        if (isOneSizeProduct && sizeSelector) {
            sizeSelector.style.display = "none";
        }

        addToCartButton.addEventListener("click", function () {
            const size = isOneSizeProduct ? "One Size" : document.getElementById("productSize").value;
            const color = document.getElementById("productColor").value;
            const quantity = Number(document.getElementById("productQuantity").value);

            if (!Number.isInteger(quantity) || quantity < 1 || quantity > 10) {
                alert("Please choose a quantity between 1 and 10.");
                return;
            }

            let cart = JSON.parse(localStorage.getItem("cart")) || [];

            const existing = cart.find(item =>
                Number(item.product_id) === Number(product.product_id) &&
                item.size === size &&
                item.color === color
            );

            const currentQuantity = existing ? Number(existing.quantity) : 0;

            if (currentQuantity + quantity > Math.min(10, Number(product.stock_quantity))) {
                alert("The requested quantity is not available.");
                return;
            }

            if (existing) {
                existing.quantity += quantity;
            } else {
                cart.push({
                    product_id: product.product_id,
                    name: product.product_name,
                    price: Number(product.price),
                    size,
                    color,
                    quantity
                });
            }

            localStorage.setItem("cart", JSON.stringify(cart));
            alert(`${product.product_name} added to your cart successfully!`);
            window.location.href = "cart.html";
        });
    } catch (error) {
        showNotFound(error.message);
    }
}

function showNotFound(message = "") {
    document.querySelector(".details-layout").innerHTML = `
        <div>
            <h1>Product Not Found</h1>
            <p>${message || "Please return to the products page and choose a product."}</p>
            <a href="products.html">Back to Products</a>
        </div>
    `;
}

loadProduct();
