document.addEventListener("DOMContentLoaded", function () {

    const passwordInput = document.getElementById("password");

    const togglePassword = document.getElementById("togglePassword");

    const eyeIcon = document.getElementById("eyeIcon");

    const eyeOffIcon = document.getElementById("eyeOffIcon");

    if (!passwordInput || !togglePassword || !eyeIcon || !eyeOffIcon) {
        return;
    }

    togglePassword.addEventListener("click", function () {

        const isPasswordHidden = passwordInput.type === "password";

        passwordInput.type = isPasswordHidden
            ? "text"
            : "password";

        eyeIcon.hidden = isPasswordHidden;

        eyeOffIcon.hidden = !isPasswordHidden;

        togglePassword.setAttribute(
            "aria-label",
            isPasswordHidden ? "Hide password" : "Show password"
        );

        togglePassword.setAttribute(
            "aria-pressed",
            String(isPasswordHidden)
        );

    });

});