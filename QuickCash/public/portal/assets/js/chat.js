class ChatApp {
    constructor(config) {
        this.config = config;
        this.currentConversationId = null;
        this.currentParticipantId = null;
        this.pollingInterval = null;
        this.isSendingMessage = false;
        this.domElements = {};

        this.init();
    }

    init() {
        this.cacheDomElements();
        this.bindEvents();
        this.loadConversations();
    }

    cacheDomElements() {
        // Cache all DOM elements
        this.domElements = {
            chatMessages: document.getElementById("chat-messages"),
            messageInput: document.getElementById("message-input"),
            sendButton: document.getElementById("send-button"),
            fileInput: document.getElementById("file-input"),
            conversationList: document.getElementById("conversation-list"),
            searchContacts: document.getElementById("search-contacts"),
            chatStarter: document.querySelector(".custom-chat-starter"),
            filePreview: document.getElementById("file-preview"),
            messageInputContainer: document.getElementById(
                "message-input-container"
            ),
            startConversationBtn: document.getElementById(
                "start-conversation-btn"
            ),
        };
    }

    bindEvents() {
        this.domElements.sendButton.addEventListener("click", () =>
            this.sendMessage()
        );
        this.domElements.messageInput.addEventListener("keypress", (e) => {
            if (e.key === "Enter") this.sendMessage();
        });
        this.domElements.fileInput.addEventListener("change", () =>
            this.handleFileSelect()
        );
        this.domElements.searchContacts.addEventListener("input", () =>
            this.filterConversations()
        );
        this.domElements.startConversationBtn.addEventListener("click", () =>
            this.startConversationWithAdmin()
        );
    }

    // ========== CONVERSATION METHODS ==========

    async loadConversations() {
        try {
            const response = await fetch(this.config.routes.conversations);
            if (!response.ok) throw new Error("Failed to load conversations");
            const data = await response.json();
            this.renderConversations(data);
        } catch (error) {
            console.error("Error loading conversations:", error);
            this.showError(
                this.domElements.conversationList,
                "Failed to load conversations"
            );
        }
    }

    renderConversations(conversations) {
        const conversationList = this.domElements.conversationList;
        const currentUserId = this.config.currentUserId;

        conversationList.innerHTML = "";

        if (conversations.length === 0) {
            conversationList.innerHTML = `
                <div class="text-center py-4">
                    <p>No conversations yet</p>
                </div>
            `;
            return;
        }

        conversations.forEach((conversation) => {
            const participant =
                conversation.initiator_id === currentUserId
                    ? conversation.participant
                    : conversation.initiator;
            const avatarUrl = participant.profile_picture
                ? `${this.config.assets.profileImages}/${participant.profile_picture}`
                : this.config.assets.defaultAvatar;
            const lastMessage = conversation.last_message;
            const isUnread =
                lastMessage &&
                !lastMessage.is_read &&
                lastMessage.sender_id !== currentUserId;

            const conversationElement = document.createElement("div");
            conversationElement.className =
                "cursor-pointer custom-chat-user px-2 py-3 position-relative mb-2";
            conversationElement.innerHTML = `
                ${isUnread ? '<div class="unread-indicator"></div>' : ""}
                <p class="mb-0 text-sm position-absolute end-0 pe-2">
                    ${this.formatTime(
                        lastMessage?.created_at || conversation.created_at
                    )}
                </p>
                <div class="d-flex gap-2 align-items-center">
                    <div class="d-flex justify-content-center">
                        <div class="position-relative" style="width: max-content">
                            <div class="avatar avatar-md bg-light me-3 rounded-circle overflow-hidden" style="width: 40px; height: 40px; border: 1px solid rgba(20, 20, 20, 0.2);">
                                <img src="${avatarUrl}" style="width: 100%; height: 100%; object-fit: cover;" />
                            </div>
                            <div class="status-indicator"></div>
                        </div>
                        <h6 class="mt-3 text-sm">${this.escapeHtml(
                            participant.first_name + " " + participant.last_name
                        )}</h6>
                    </div>
                </div>
                <p class="text-sm text-muted mt-1">
                    ${
                        lastMessage
                            ? (lastMessage.sender_id === currentUserId
                                  ? "You: "
                                  : "") +
                              (lastMessage.message
                                  ? this.escapeHtml(lastMessage.message)
                                  : "Sent an attachment")
                            : "No messages yet"
                    }
                </p>
            `;

            conversationElement.addEventListener("click", () => {
                this.selectConversation(
                    conversation,
                    participant,
                    conversationElement
                );
            });

            conversationList.appendChild(conversationElement);
        });
    }

    selectConversation(conversation, participant, element) {
        document.querySelectorAll(".custom-chat-user").forEach((el) => {
            el.classList.remove("active-conversation");
        });

        element.classList.add("active-conversation");
        this.openConversation(conversation.id, participant.id);
    }

    filterConversations() {
        const term = this.domElements.searchContacts.value.toLowerCase();
        const conversations = document.querySelectorAll(".custom-chat-user");

        conversations.forEach((conversation) => {
            const name = conversation
                .querySelector("h6")
                .textContent.toLowerCase();
            const lastMessage = conversation
                .querySelector("p.text-muted")
                .textContent.toLowerCase();
            conversation.style.display =
                name.includes(term) || lastMessage.includes(term)
                    ? "block"
                    : "none";
        });
    }

    // ========== MESSAGE METHODS ==========

    async openConversation(conversationId, participantId) {
        clearInterval(this.pollingInterval);

        this.currentConversationId = conversationId;
        this.currentParticipantId = participantId;

        this.domElements.chatStarter.style.display = "none";
        this.domElements.chatMessages.style.display = "block";
        this.domElements.messageInputContainer.style.display = "flex";

        await this.markMessagesAsRead(conversationId);
        this.loadMessages(conversationId);
        this.startPolling(conversationId);
    }

    async markMessagesAsRead(conversationId) {
        if (!conversationId) return;

        try {
            const url = this.config.routes.markRead.replace(
                ":id",
                conversationId
            );
            const formData = new FormData();
            formData.append("_token", this.config.csrfToken);

            const response = await fetch(url, {
                method: "POST",
                body: formData,
            });

            if (!response.ok)
                throw new Error(`HTTP error! status: ${response.status}`);
            return await response.json();
        } catch (error) {
            console.error("Error marking messages as read:", error);
            throw error;
        }
    }

    startPolling(conversationId) {
        this.pollingInterval = setInterval(() => {
            this.loadMessages(conversationId, true);
        }, 3000);
    }

    async loadMessages(conversationId, silent = false) {
        try {
            const messageUrl = this.config.routes.messages.replace(
                ":id",
                conversationId
            );
            const response = await fetch(messageUrl);

            if (!response.ok) throw new Error("Failed to load messages");

            const messages = await response.json();
            this.renderMessages(messages, silent);
        } catch (error) {
            console.error("Error loading messages:", error);
            if (!silent)
                this.showError(
                    this.domElements.chatMessages,
                    "Failed to load messages"
                );
        }
    }

    renderMessages(messages, silent) {
        if (!silent) {
            this.domElements.chatMessages.innerHTML = "";
        } else {
            const existingMessageIds = Array.from(
                this.domElements.chatMessages.querySelectorAll(
                    ".chat-message-container"
                )
            ).map((el) => el.dataset.messageId);
            messages = messages.filter(
                (message) => !existingMessageIds.includes(message.id.toString())
            );
            if (messages.length === 0) return;
        }

        let lastDate = null;
        messages.forEach((message) => {
            const messageDate = new Date(message.created_at).toDateString();
            if (lastDate !== messageDate) {
                lastDate = messageDate;
                this.addDateSeparator(message.created_at);
            }
            this.appendMessage(message);
        });

        if (!silent || messages.length > 0) {
            this.scrollToBottom();
        }
    }

    async sendMessage() {
        if (this.isSendingMessage) return;

        const message = this.domElements.messageInput.value.trim();
        const files = this.domElements.fileInput.files;

        if (!message && files.length === 0) return;

        this.isSendingMessage = true;
        this.domElements.sendButton.disabled = true;

        try {
            const formData = new FormData();
            formData.append("conversation_id", this.currentConversationId);
            formData.append("message", message);

            for (let i = 0; i < files.length; i++) {
                formData.append("files[]", files[i]);
            }
            formData.append("_token", this.config.csrfToken);

            const response = await fetch(this.config.routes.sendMessage, {
                method: "POST",
                body: formData,
            });

            if (!response.ok) throw new Error("Failed to send message");

            const data = await response.json();
            this.domElements.messageInput.value = "";
            this.domElements.fileInput.value = "";
            this.domElements.filePreview.innerHTML = "";

            this.appendMessage(data.message);
            this.scrollToBottom();
            this.loadConversations();
        } catch (error) {
            console.error("Error sending message:", error);
            this.showError(
                this.domElements.chatMessages,
                "Failed to send message"
            );
        } finally {
            this.isSendingMessage = false;
            this.domElements.sendButton.disabled = false;
        }
    }

    appendMessage(message) {
        const isCurrentUser = message.sender_id === this.config.currentUserId;
        const senderAvatar = message.sender.profile_picture
            ? `${this.config.assets.profileImages}/${message.sender.profile_picture}`
            : this.config.assets.defaultAvatar;

        const receiverAvatar = this.config.adminData.profile_picture
            ? `${this.config.assets.profileImages}/${this.config.adminData.profile_picture}`
            : this.config.assets.defaultAvatar;

        let messageContent = "";
        if (message.message) {
            messageContent += `<p style="margin: 0">${this.escapeHtml(
                message.message
            )}</p>`;
        }

        if (message.documents?.length > 0) {
            message.documents.forEach((doc) => {
                const cleanPath = doc.path.replace(/^storage[\\/]/, "");
                const fileUrl = `${this.config.assets.storage}/${cleanPath}`;

                messageContent += `
                    <div class="document-preview">
                        <i class="${this.getFileIcon(doc.extension)}"></i>
                        <a href="${fileUrl}" download="${this.escapeHtml(
                    doc.name
                )}" target="_blank">
                            ${this.escapeHtml(doc.name)} (${this.formatFileSize(
                    doc.size
                )})
                        </a>
                    </div>
                `;
            });
        }

        const messageElement = document.createElement("div");
        messageElement.className = isCurrentUser
            ? "align-self-end mb-3 chat-message-container"
            : "align-self-start mb-3 chat-message-container";
        messageElement.dataset.messageId = message.id;

        messageElement.innerHTML = `
            <div class="d-flex align-items-end" style="gap: 10px">
                ${
                    !isCurrentUser
                        ? `<img src="${receiverAvatar}" alt="User" style="width: 40px; height: 40px; border-radius: 100%;" /><span class="text-xs mt-1" style="font-size: 0.7rem; line-height: 1.2">${message.sender.first_name}</span>`
                        : ""
                }

                <div class="chat-message ${
                    isCurrentUser
                        ? "sent custom-right-message"
                        : "custom-left-message"
                }">
                    ${messageContent}
                </div>

                ${
                    isCurrentUser
                        ? `<img src="${senderAvatar}" alt="User" style="width: 30px; height: 30px; border-radius: 100%;" /><span class="text-xs mt-1" style="font-size: 0.7rem; line-height: 1.2">You</span>`
                        : ""
                }
            </div>
            <span style="font-size: 0.8rem; color: #6c757d; ${
                isCurrentUser ? "" : "text-align: right; display: block;"
            } margin-top: 8px;">
                ${this.formatTime(message.created_at)}
                ${
                    isCurrentUser
                        ? '<i class="fas fa-check-double ms-1" style="color: #6c757d;"></i>'
                        : ""
                }
            </span>
        `;

        this.domElements.chatMessages.appendChild(messageElement);
        this.scrollToBottom();
    }

    // ========== HELPER METHODS ==========

    addDateSeparator(dateString) {
        const separator = document.createElement("div");
        separator.className = "message-date-separator";
        separator.textContent = this.formatDate(dateString);
        this.domElements.chatMessages.appendChild(separator);
    }

    scrollToBottom() {
        this.domElements.chatMessages.scrollTop =
            this.domElements.chatMessages.scrollHeight;
    }

    formatTime(dateString) {
        if (!dateString) return "";
        try {
            const date = new Date(dateString);
            return date.toLocaleTimeString([], {
                hour: "2-digit",
                minute: "2-digit",
            });
        } catch {
            return "";
        }
    }

    formatDate(dateString) {
        if (!dateString) return "";
        try {
            const date = new Date(dateString);
            const today = new Date();

            if (date.toDateString() === today.toDateString()) return "TODAY";

            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            if (date.toDateString() === yesterday.toDateString())
                return "YESTERDAY";

            return date.toLocaleDateString([], {
                month: "short",
                day: "numeric",
                year: "numeric",
            });
        } catch {
            return "";
        }
    }

    formatFileSize(bytes) {
        if (!bytes || isNaN(bytes)) return "0 Bytes";
        const k = 1024;
        const sizes = ["Bytes", "KB", "MB", "GB"];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
    }

    getFileIcon(extension) {
        const fileTypes = {
            pdf: "far fa-file-pdf",
            doc: "far fa-file-word",
            docx: "far fa-file-word",
            xls: "far fa-file-excel",
            xlsx: "far fa-file-excel",
            ppt: "far fa-file-powerpoint",
            pptx: "far fa-file-powerpoint",
            jpg: "far fa-file-image",
            jpeg: "far fa-file-image",
            png: "far fa-file-image",
            gif: "far fa-file-image",
            zip: "far fa-file-archive",
            rar: "far fa-file-archive",
            txt: "far fa-file-alt",
        };

        return fileTypes[extension?.toLowerCase()] || "far fa-file";
    }

    escapeHtml(unsafe) {
        if (!unsafe) return "";
        return unsafe
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    showError(element, message) {
        const errorHtml = `
            <div class="alert alert-danger alert-dismissible fade show">
                ${this.escapeHtml(message)}.
                <a href="javascript:void(0)" onclick="this.parentElement.remove()">Dismiss</a>
            </div>
        `;

        element.insertAdjacentHTML("afterbegin", errorHtml);

        setTimeout(() => {
            const alert = element.querySelector(".alert-danger");
            if (alert) alert.remove();
        }, 2000);
    }

    async startConversationWithAdmin() {
        try {
            const response = await fetch(
                this.config.routes.checkAdminConversation
            );
            if (!response.ok)
                throw new Error("Failed to check existing conversation");

            const data = await response.json();

            if (data.conversation) {
                this.openConversation(
                    data.conversation.id,
                    data.conversation.participant.id
                );
            } else {
                const createResponse = await fetch(
                    this.config.routes.startWithAdmin,
                    {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": this.config.csrfToken,
                        },
                        body: JSON.stringify({
                            message: "Hello, I'd like to start a conversation",
                        }),
                    }
                );

                if (!createResponse.ok)
                    throw new Error("Failed to start conversation");

                const newConversation = await createResponse.json();
                this.openConversation(
                    newConversation.conversation.id,
                    newConversation.conversation.participant.id
                );
            }

            this.loadConversations();
        } catch (error) {
            console.error("Error starting conversation:", error);
            this.showError(
                this.domElements.chatMessages,
                "Failed to start conversation with admin"
            );
        }
    }

    handleFileSelect() {
        const previewContainer = this.domElements.filePreview;
        const files = this.domElements.fileInput.files;

        previewContainer.innerHTML = ""; // Clear previous previews

        Array.from(files).forEach((file) => {
            const fileType = file.type;
            const fileName = this.escapeHtml(file.name);
            const fileSize = this.formatFileSize(file.size);

            const fileElement = document.createElement("div");
            fileElement.className = "file-preview-item mb-2";

            // Image Preview
            if (fileType.startsWith("image/")) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    fileElement.innerHTML = `
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="${e.target.result}" alt="${fileName}" style="max-width: 80px; max-height: 80px; border-radius: 4px;" />
                        <div>
                            <p class="mb-0"><strong>${fileName}</strong></p>
                            <small>${fileSize}</small>
                        </div>
                    </div>
                `;
                    previewContainer.appendChild(fileElement);
                };
                reader.readAsDataURL(file);
            } else {
                // Non-image (PDF, Word, etc.)
                const iconClass = this.getFileIcon(file.name.split(".").pop());

                fileElement.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="${iconClass}" style="font-size: 1.5rem;"></i>
                    <div>
                        <p class="mb-0"><strong>${fileName}</strong></p>
                        <small>${fileSize}</small>
                    </div>
                </div>
            `;
                previewContainer.appendChild(fileElement);
            }
        });
    }
}

// Initialize when DOM is ready
document.addEventListener("DOMContentLoaded", () => {
    if (window.chatConfig) {
        new ChatApp(window.chatConfig);
    }
});
