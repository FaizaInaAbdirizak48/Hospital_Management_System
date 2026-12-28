
const form = document.getElementById("loginForm");
const message = document.getElementById("loginMessage");
const button = document.getElementById("signinButton");

document.getElementById("togglePassword").addEventListener("click", () => {
    const password = document.getElementById("password");
    const toggle = document.getElementById("togglePassword");

    password.type = password.type === "password" ? "text" : "password";
    toggle.textContent = password.type === "password" ? "Show" : "Hide";
});

form.addEventListener("submit", async (event) => {
    event.preventDefault();

    message.textContent = "";
    button.disabled = true;
    button.textContent = "Signing in...";

    try {
        const response = await fetch("../api/auth/login.php", {
            method: "POST",
            credentials: "same-origin",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                login: document.getElementById("username").value.trim(),
                password: document.getElementById("password").value,
                remember_me: document.getElementById("rememberMe").checked
            })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Login failed.");
        }

        window.location.href = "dashboard/index.php";

    } catch (error) {
        message.textContent = error.message;
    } finally {
        button.disabled = false;
        button.textContent = "Sign In →";
    }
});
