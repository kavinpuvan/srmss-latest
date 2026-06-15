// SRMSS UI Interactions and Animations

document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Sidebar Collapsible Toggle
    const sidebar = document.getElementById("sidebar");
    const sidebarToggle = document.getElementById("sidebar-toggle");
    
    if (sidebar && sidebarToggle) {
        sidebarToggle.addEventListener("click", function() {
            sidebar.classList.toggle("collapsed");
            // Save state in localStorage for persistent preferences
            const isCollapsed = sidebar.classList.contains("collapsed");
            localStorage.setItem("sidebar-collapsed", isCollapsed);
        });

        // Restore sidebar state from localStorage
        const savedState = localStorage.getItem("sidebar-collapsed");
        if (savedState === "true") {
            sidebar.classList.add("collapsed");
        }
    }

    // 2. Password Visibility Toggle
    const passwordToggle = document.querySelector(".password-toggle");
    if (passwordToggle) {
        passwordToggle.addEventListener("click", function() {
            const passwordInput = document.getElementById("password");
            if (passwordInput) {
                if (passwordInput.type === "password") {
                    passwordInput.type = "text";
                    passwordToggle.classList.remove("fa-eye");
                    passwordToggle.classList.add("fa-eye-slash");
                } else {
                    passwordInput.type = "password";
                    passwordToggle.classList.remove("fa-eye-slash");
                    passwordToggle.classList.add("fa-eye");
                }
            }
        });
    }

    // 3. Auto-dismiss Alert Boxes (Fade Out)
    const alerts = document.querySelectorAll(".alert");
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = "opacity 0.6s ease, transform 0.6s ease";
            alert.style.opacity = "0";
            alert.style.transform = "translateY(-10px)";
            setTimeout(function() {
                alert.remove();
            }, 600); // Wait for transition to complete
        }, 5000); // Let it show for 5 seconds
    });

    // 4. Highlight Active Navigation Menu Item
    const currentPath = window.location.pathname;
    const sidebarLinks = document.querySelectorAll(".sidebar-link");
    
    sidebarLinks.forEach(function(link) {
        const href = link.getAttribute("href");
        // Check if current URL ends with the link target
        if (href && (currentPath.endsWith(href) || currentPath.includes("/" + href))) {
            // Remove active from any other item
            document.querySelectorAll(".sidebar-item").forEach(item => item.classList.remove("active"));
            // Set active to parent list item
            link.parentElement.classList.add("active");
        }
    });
});
