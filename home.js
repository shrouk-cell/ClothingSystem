const featuredContainer = document.getElementById("featuredProducts");

const fallbackImages = {
    1: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600",
    2: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=600",
    3: "https://images.unsplash.com/photo-1762154057377-cc9d3dd6900c?auto=format&fit=crop&w=900&q=80"
};

async function loadFeaturedProducts() {
    try {
        const response = await fetch("api/products.php");
        const result = await response.json();

        if (!result.success) throw new Error(result.message);

        result.data.products.slice(0, 3).forEach(product => {
            const card = document.createElement("div");
            card.className = "product-card";

            const imageBox = document.createElement("div");
            imageBox.className = "product-image";

            const image = document.createElement("img");
            image.src = product.image_path || fallbackImages[product.product_id] || "";
            image.alt = product.product_name;
            image.onerror = function () {
                this.onerror = null;
                this.src = fallbackImages[product.product_id] || "https://via.placeholder.com/600x500?text=Clothing";
            };
            imageBox.appendChild(image);

            const name = document.createElement("h3");
            name.textContent = product.product_name;
            const description = document.createElement("p");
            description.textContent = product.description || "";
            const price = document.createElement("p");
            price.textContent = `EGP ${Number(product.price).toFixed(2)}`;
            const link = document.createElement("a");
            link.href = `product-details.html?product=${product.product_id}`;
            link.className = "btn";
            link.textContent = "View Details";

            card.append(imageBox, name, description, price, link);
            featuredContainer.appendChild(card);
        });
    } catch (error) {
        featuredContainer.innerHTML = "<p>Unable to load featured products.</p>";
    }
}

loadFeaturedProducts();
