class CustomToaster {
    constructor() {
        this.toasterContainer = null;
        this.init();
        this.addGlobalStyles();
    }

    init() {
        if (!document.getElementById("toaster-container")) {
            this.toasterContainer = document.createElement("div");
            this.toasterContainer.id = "toaster-container";
            this.toasterContainer.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                display: flex;
                flex-direction: column;
                gap: 10px;
            `;
            document.body.appendChild(this.toasterContainer);
        } else {
            this.toasterContainer =
                document.getElementById("toaster-container");
        }
    }

    addGlobalStyles() {
        const styleId = "toaster-global-styles";
        if (!document.getElementById(styleId)) {
            const style = document.createElement("style");
            style.id = styleId;
            style.textContent = `
                @keyframes toastIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes toastOut {
                    to { transform: translateY(-20px); opacity: 0; }
                }
                .toast {
                    will-change: transform, opacity;
                }
            `;
            document.head.appendChild(style);
        }
    }

    show(message, options = {}) {
        const {
            type = "info",
            duration = 5000,
            dismissible = true,
            title = "",
            icon = "",
            animate = true,
            onHide = null, // New callback option
        } = options;

        const toast = document.createElement("div");
        toast.className = `toast toast-${type}`;
        toast.style.cssText = `
            padding: 12px 20px;
            border-radius: 4px;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            max-width: 300px;
            word-break: break-word;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            animation: toastIn 0.3s ease forwards;
        `;

        const colors = {
            info: "#3498db",
            success: "#2ecc71",
            warning: "#f39c12",
            error: "#e74c3c",
        };
        toast.style.backgroundColor = colors[type] || colors.info;

        if (icon) {
            const iconElement = document.createElement("span");
            iconElement.innerHTML = icon;
            iconElement.style.marginRight = "10px";
            toast.appendChild(iconElement);
        }

        const content = document.createElement("div");

        if (title) {
            const titleElement = document.createElement("div");
            titleElement.innerHTML = title;
            titleElement.style.fontWeight = "bold";
            titleElement.style.marginBottom = "5px";
            titleElement.style.color = "#fff";
            content.appendChild(titleElement);
        }

        const messageElement = document.createElement("div");
        messageElement.textContent = message;
        messageElement.style.color = "#fff";
        content.appendChild(messageElement);
        toast.appendChild(content);

        if (dismissible) {
            const closeButton = document.createElement("button");
            closeButton.textContent = "×";
            closeButton.style.cssText = `
                background: transparent;
                border: none;
                color: #fff;
                position: absolute;
                top: 5px;
                right: 5px;
                cursor: pointer;
                font-size: 1.2em;
                line-height: 1;
            `;
            closeButton.addEventListener("click", () =>
                this.removeToast(toast, onHide)
            );
            toast.appendChild(closeButton);
        }

        this.toasterContainer.appendChild(toast);

        if (duration > 0) {
            setTimeout(() => {
                this.removeToast(toast, onHide);
            }, duration);
        }

        return toast;
    }

    removeToast(toast, callback = null) {
        if (toast && toast.parentNode) {
            toast.style.animation = "toastOut 0.3s ease forwards";
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                    // Execute callback after toast is completely removed
                    if (typeof callback === "function") {
                        callback();
                    }
                }
            }, 300);
        }
    }

    // Convenience methods with callback support
    info(message, options = {}) {
        return this.show(message, { ...options, type: "info" });
    }

    success(message, options = {}) {
        return this.show(message, { ...options, type: "success" });
    }

    warning(message, options = {}) {
        return this.show(message, { ...options, type: "warning" });
    }

    error(message, options = {}) {
        return this.show(message, { ...options, type: "error" });
    }
}

// Initialize
window.Toaster = new CustomToaster();
