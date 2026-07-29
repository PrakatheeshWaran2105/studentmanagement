function confirmDelete() {
    return confirm("Are you sure you want to delete this student?");
}

document.addEventListener("DOMContentLoaded", () => {
    // Password match validation in forms
    const regForm = document.getElementById("registerForm");
    if (regForm) {
        regForm.addEventListener("submit", (e) => {
            const p = document.getElementById("password");
            const c = document.getElementById("confirm_password");
            if (p && c && p.value !== c.value) {
                e.preventDefault();
                alert("Passwords do not match");
            }
        });
    }

    // Role tab switching on Login page
    const tabBtns = document.querySelectorAll(".login-tab-btn");
    const roleInput = document.getElementById("loginRoleInput");
    const tabContents = document.querySelectorAll(".login-tab-content");

    if (tabBtns.length > 0 && roleInput) {
        tabBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                const targetRole = btn.getAttribute("data-role");
                
                tabBtns.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
                
                roleInput.value = targetRole;

                tabContents.forEach(content => {
                    if (content.id === targetRole + "LoginTab") {
                        content.classList.add("active");
                    } else {
                        content.classList.remove("active");
                    }
                });
            });
        });
    }
});