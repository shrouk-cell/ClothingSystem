const API = "api";

const filterButtons = document.querySelectorAll(".filter-buttons button");
const productContainer = document.querySelector(".product-container");
const searchInput = document.getElementById("productSearch");
const searchForm = document.getElementById("productSearchForm");
const clearSearchButton = document.getElementById("clearProductSearch");
const searchMessage = document.getElementById("searchMessage");

let allProducts = [];
let activeCategory = "all";
let activeSearch = "";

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

function categoryName(id) {
    return {1: "men", 2: "women", 3: "kids", 4: "accessories"}[id] || "all";
}

function createProductCard(product) {
    const card = document.createElement("div");
    card.className = "product-card";
    card.dataset.category = categoryName(product.category_id);

    const imageBox = document.createElement("div");
    imageBox.className = "product-image";

    const img = document.createElement("img");
    img.src = product.image_path ? product.image_path : (fallbackImages[product.product_id] || "");
    img.alt = product.product_name;
    img.onerror = function () {
        this.src = fallbackImages[product.product_id] || "https://via.placeholder.com/600x500?text=Clothing";
    };
    imageBox.appendChild(img);

    const name = document.createElement("h3");
    name.textContent = product.product_name;

    const desc = document.createElement("p");
    desc.textContent = product.description || "";

    const price = document.createElement("p");
    price.textContent = `EGP ${Number(product.price).toFixed(2)}`;

    const link = document.createElement("a");
    link.href = `product-details.html?product=${product.product_id}`;
    link.className = "btn";
    link.textContent = "View Details";

    card.append(imageBox, name, desc, price, link);
    return card;
}

function renderProducts() {
    productContainer.innerHTML = "";

    const query = activeSearch.toLocaleLowerCase();
    const products = allProducts.filter(product => {
        const matchesCategory = activeCategory === "all" || categoryName(product.category_id) === activeCategory;
        const searchableText = `${product.product_name || ""} ${product.description || ""}`.toLocaleLowerCase();
        return matchesCategory && (!query || searchableText.includes(query));
    });

    if (searchMessage) {
        searchMessage.textContent = query
            ? `${products.length} result(s) for “${activeSearch}”`
            : `${products.length} product(s) available`;
    }

    if (products.length === 0) {
        productContainer.innerHTML = "<p>No products match your search. Try another name or clear the search.</p>";
        return;
    }

    products.forEach(product => productContainer.appendChild(createProductCard(product)));
}

async function loadProducts() {
    try {
        const response = await fetch(`${API}/products.php`);
        const result = await response.json();

        if (!result.success) throw new Error(result.message);

        allProducts = result.data.products;
        const params = new URLSearchParams(window.location.search);
        activeSearch = (params.get("search") || "").trim();
        if (searchInput) searchInput.value = activeSearch;
        renderProducts();
    } catch (error) {
        productContainer.innerHTML = `<p>Unable to load products. ${error.message}</p>`;
    }
}

filterButtons.forEach(button => {
    button.addEventListener("click", function () {
        const selectedCategory = this.dataset.filter;

        filterButtons.forEach(btn => btn.classList.remove("active"));
        this.classList.add("active");

        activeCategory = selectedCategory;
        renderProducts();
    });
});

loadProducts();

if (searchForm) {
    searchForm.addEventListener("submit", function (event) {
        event.preventDefault();
        activeSearch = searchInput.value.trim();
        renderProducts();
    });
}

if (clearSearchButton) {
    clearSearchButton.addEventListener("click", function () {
        searchInput.value = "";
        activeSearch = "";
        activeCategory = "all";
        filterButtons.forEach(button => {
            button.classList.toggle("active", button.dataset.filter === "all");
        });
        renderProducts();
    });
}
