const loginForm = document.getElementById("loginForm");
const registerForm = document.getElementById("registerForm");

document.getElementById("showRegister").addEventListener("click", function(event) {
    event.preventDefault();
    loginForm.style.display = "none";
    registerForm.style.display = "block";
});

document.getElementById("showLogin").addEventListener("click", function(event) {
    event.preventDefault();
    registerForm.style.display = "none";
    loginForm.style.display = "block";
});

document.getElementById("register").addEventListener("submit", async function(event) {
    event.preventDefault();

    const data = {
        full_name: document.getElementById("registerName").value.trim(),
        email: document.getElementById("registerEmail").value.trim(),
        password: document.getElementById("registerPassword").value
    };

    try {
        const response = await fetch("api/register.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!result.success) {
            alert(result.message);
            return;
        }

        alert(result.message);
        this.reset();
        registerForm.style.display = "none";
        loginForm.style.display = "block";
    } catch (error) {
        alert("Unable to connect to the server.");
    }
});

document.getElementById("login").addEventListener("submit", async function(event) {
    event.preventDefault();

    const data = {
        email: document.getElementById("loginEmail").value.trim(),
        password: document.getElementById("loginPassword").value
    };

    try {
        const response = await fetch("api/login.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            credentials: "same-origin",
            cache: "no-store",
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            alert(result.message || "Login failed.");
            return;
        }

        const user = result.data.user || {};
        alert(`Welcome ${user.full_name}!`);

        // Redirect according to the role stored in the database session.
        if (String(user.role).toLowerCase() === "admin") {
            window.location.href = "admin_dashboard.php";
        } else {
            window.location.href = "index.html";
        }
    } catch (error) {
        alert("Unable to connect to the server.");
    }
});
