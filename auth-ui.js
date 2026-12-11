/* Clozex: render the current signed-in account from the PHP session. */
(async function () {
    async function updateAccountNavigation() {
        const navList = document.querySelector(".navbar ul");
        if (!navList) return;

        try {
            const response = await fetch("api/me.php", {
                method: "GET",
                credentials: "same-origin",
                cache: "no-store",
                headers: { "Accept": "application/json" }
            });
            if (!response.ok) throw new Error("Session check failed: " + response.status);

            const result = await response.json();
            if (!result.success || !result.data || !result.data.logged_in) return;

            const user = result.data.user || {};
            const role = String(user.role || "").trim().toLowerCase();

            // Remove the guest login link for every authenticated role.
            navList.querySelectorAll('a[href="login.html"], a[href="login.php"]').forEach(link => {
                const li = link.closest("li");
                if (li) li.remove();
            });

            // Prevent duplicate account controls if this script is loaded more than once.
            navList.querySelectorAll(".clozex-account-nav, .clozex-admin-nav").forEach(el => el.remove());

            const item = document.createElement("li");
            item.className = "clozex-account-nav";

            if (role === "admin") {
                item.classList.add("clozex-admin-nav");
                const link = document.createElement("a");
                link.href = "admin_dashboard.php";
                link.textContent = "Admin Dashboard";
                item.appendChild(link);
                navList.appendChild(item);
                return;
            }

            const account = document.createElement("div");
            account.className = "clozex-account";

            const avatar = document.createElement("span");
            avatar.className = "clozex-avatar";
            const initials = String(user.full_name || "Customer")
                .trim().split(/\s+/).slice(0, 2)
                .map(part => part.charAt(0).toUpperCase()).join("");
            avatar.textContent = initials || "C";
            avatar.setAttribute("aria-hidden", "true");

            const details = document.createElement("span");
            details.className = "clozex-account-details";

            const name = document.createElement("strong");
            name.className = "clozex-account-name";
            name.textContent = user.full_name || "Customer";

            const roleLabel = document.createElement("small");
            roleLabel.className = "clozex-account-role";
            roleLabel.textContent = "Customer";

            details.append(name, roleLabel);
            account.append(avatar, details);
            item.appendChild(account);
            navList.appendChild(item);

            const logoutItem = document.createElement("li");
            logoutItem.className = "clozex-logout-nav";
            const logoutLink = document.createElement("a");
            logoutLink.href = "#";
            logoutLink.textContent = "Logout";
            logoutLink.addEventListener("click", async event => {
                event.preventDefault();
                try {
                    await fetch("api/logout.php", {
                        method: "POST",
                        credentials: "same-origin",
                        cache: "no-store"
                    });
                } catch (error) {
                    console.error("Logout request failed:", error);
                }
                window.location.replace("index.html");
            });
            logoutItem.appendChild(logoutLink);
            navList.appendChild(logoutItem);
        } catch (error) {
            console.error("Clozex account navigation could not load:", error);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", updateAccountNavigation, { once: true });
    } else {
        updateAccountNavigation();
    }
})();