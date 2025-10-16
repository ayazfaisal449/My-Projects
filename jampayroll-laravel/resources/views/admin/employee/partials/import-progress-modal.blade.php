<!-- Import Progress Modal -->
<div class="modal fade" id="importProgressModal" tabindex="-1" role="dialog" aria-labelledby="importProgressModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importProgressModalLabel">
                    <i class="fas fa-upload mr-2"></i>Employee Import Progress
                </h5>
            </div>
            <div class="modal-body text-center">
                <div class="mb-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <h6>Status: <span id="importStatus" class="badge badge-info">STARTING</span></h6>
                </div>
                
                <div class="progress mb-3" style="height: 25px;">
                    <div id="importProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                         role="progressbar" style="width: 10%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">
                        10%
                    </div>
                </div>
                
                <p id="importMessage" class="text-muted">Preparing import...</p>
                
                <div class="mt-4">
                    <small class="text-muted">
                        <i class="fas fa-info-circle mr-1"></i>
                        Large files may take several minutes to process. Please do not close this window.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location.reload()">
                    <i class="fas fa-times mr-1"></i>Cancel & Refresh
                </button>
            </div>
        </div>
    </div>
</div>

<style>
#importProgressModal .modal-content {
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

#importProgressModal .progress {
    border-radius: 15px;
    background-color: #e9ecef;
}

#importProgressModal .progress-bar {
    border-radius: 15px;
    transition: width 0.6s ease;
}

#importProgressModal .spinner-border {
    width: 3rem;
    height: 3rem;
}

#importStatus {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
}
</style>
