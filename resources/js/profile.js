(() => {
    /* ---------- Form kata sandi (halaman /profile/security) ---------- */
    const $ = (id) => document.getElementById(id);
    const passwordForm = $("passwordForm");

    if (passwordForm) {
        const currentPassword = $("currentPassword");
        const newPassword = $("newPassword");
        const confirmPassword = $("confirmPassword");

        passwordForm.addEventListener("submit", (event) => {
            const current = currentPassword ? currentPassword.value : "";
            const next = newPassword ? newPassword.value : "";
            const confirm = confirmPassword ? confirmPassword.value : "";

            if (!current || next.length < 8 || next !== confirm) {
                event.preventDefault();
                (newPassword || passwordForm).focus();
                passwordForm.reportValidity();
            }
        });
    }
})();
