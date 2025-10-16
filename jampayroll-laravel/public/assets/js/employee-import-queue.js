/**
 * Employee Import Queue Management
 * Handles progress tracking for queued employee imports
 */

class EmployeeImportQueue {
    constructor() {
        this.importId = null;
        this.statusCheckInterval = null;
        this.maxRetries = 60; // Check for 5 minutes (60 * 5 seconds)
        this.retryCount = 0;
    }

    /**
     * Start import process
     */
    startImport(formData) {
        // Show progress modal
        this.showProgressModal();
        
        // Submit import
        fetch('/admin/employee-management/import', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.importId = data.import_id;
                this.updateProgress('queued', 'Import queued for processing...');
                this.startStatusChecking();
            } else {
                this.showError(data.message);
            }
        })
        .catch(error => {
            console.error('Import failed:', error);
            this.showError('Failed to start import: ' + error.message);
        });
    }

    /**
     * Start checking import status
     */
    startStatusChecking() {
        this.statusCheckInterval = setInterval(() => {
            this.checkStatus();
        }, 5000); // Check every 5 seconds
    }

    /**
     * Check import status
     */
    checkStatus() {
        if (!this.importId || this.retryCount >= this.maxRetries) {
            this.stopStatusChecking();
            if (this.retryCount >= this.maxRetries) {
                this.showError('Import status check timed out');
            }
            return;
        }

        fetch(`/admin/employee-management/import-status?import_id=${this.importId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const status = data.status;
                this.updateProgress(status.status, status.message);

                if (status.status === 'completed') {
                    this.stopStatusChecking();
                    this.showSuccess('Import completed successfully!');
                } else if (status.status === 'failed') {
                    this.stopStatusChecking();
                    this.showError(status.message);
                }
            } else {
                this.retryCount++;
                if (this.retryCount >= this.maxRetries) {
                    this.stopStatusChecking();
                    this.showError('Import status check failed');
                }
            }
        })
        .catch(error => {
            console.error('Status check failed:', error);
            this.retryCount++;
        });
    }

    /**
     * Stop status checking
     */
    stopStatusChecking() {
        if (this.statusCheckInterval) {
            clearInterval(this.statusCheckInterval);
            this.statusCheckInterval = null;
        }
        this.retryCount = 0;
    }

    /**
     * Show progress modal
     */
    showProgressModal() {
        const modal = document.getElementById('importProgressModal');
        if (modal) {
            modal.style.display = 'block';
            this.updateProgress('starting', 'Preparing import...');
        }
    }

    /**
     * Hide progress modal
     */
    hideProgressModal() {
        const modal = document.getElementById('importProgressModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    /**
     * Update progress display
     */
    updateProgress(status, message) {
        const statusElement = document.getElementById('importStatus');
        const messageElement = document.getElementById('importMessage');
        const progressBar = document.getElementById('importProgressBar');

        if (statusElement) statusElement.textContent = status.toUpperCase();
        if (messageElement) messageElement.textContent = message;

        // Update progress bar based on status
        if (progressBar) {
            switch (status) {
                case 'queued':
                    progressBar.style.width = '25%';
                    progressBar.className = 'progress-bar bg-info';
                    break;
                case 'processing':
                    progressBar.style.width = '75%';
                    progressBar.className = 'progress-bar bg-warning';
                    break;
                case 'completed':
                    progressBar.style.width = '100%';
                    progressBar.className = 'progress-bar bg-success';
                    break;
                case 'failed':
                    progressBar.style.width = '100%';
                    progressBar.className = 'progress-bar bg-danger';
                    break;
                default:
                    progressBar.style.width = '10%';
                    progressBar.className = 'progress-bar bg-primary';
            }
        }
    }

    /**
     * Show success message
     */
    showSuccess(message) {
        setTimeout(() => {
            this.hideProgressModal();
            // Show success notification
            if (typeof toastr !== 'undefined') {
                toastr.success(message);
            } else {
                alert(message);
            }
            // Reload page to show new employees
            window.location.reload();
        }, 2000);
    }

    /**
     * Show error message
     */
    showError(message) {
        setTimeout(() => {
            this.hideProgressModal();
            // Show error notification
            if (typeof toastr !== 'undefined') {
                toastr.error(message);
            } else {
                alert('Error: ' + message);
            }
        }, 1000);
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    const importQueue = new EmployeeImportQueue();
    
    // Handle import form submission
    const importForm = document.getElementById('employeeImportForm');
    if (importForm) {
        importForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            importQueue.startImport(formData);
        });
    }
});
