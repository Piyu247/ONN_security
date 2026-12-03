<?php
declare(strict_types=1);

/**
 * Job Details Modal Dialog Include
 */
?>
<div
    id="job-details-modal-backdrop"
    class="job-details-backdrop"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-role-title"
    hidden
>
    <div class="job-details-modal" role="document">
        <button
            type="button"
            class="modal-close-btn"
            id="modal-close-btn"
            aria-label="Close role details"
        >
            ×
        </button>

        <div class="modal-header">
            <span class="modal-team-tag" id="modal-role-team">Guarding · SAMPLE ROLE</span>
            <h2 id="modal-role-title" class="modal-title">Security Officer</h2>
            <div class="modal-meta-row">
                <span><strong>Location:</strong> <span id="modal-role-location">Pune region (illustrative)</span></span>
                <span>•</span>
                <span><strong>Type:</strong> <span id="modal-role-type">Full-time (illustrative)</span></span>
            </div>
        </div>

        <div class="modal-body">
            <div class="modal-photo-wrap">
                <img
                    id="modal-role-img"
                    src="<?= MEDIA_PATH ?>/guard-poster.jpg"
                    alt="Uniformed security officer on duty"
                    class="modal-role-photo"
                >
            </div>

            <div class="modal-section">
                <h4>Role Overview</h4>
                <p id="modal-role-overview">Front-line security officers support site procedures, observe entry points and provide a polite, watchful presence.</p>
            </div>

            <div class="modal-section">
                <h4>Key Responsibilities &amp; Duties</h4>
                <ul class="modal-duties-list" id="modal-role-duties">
                    <li>Follow agreed entry and visitor procedures.</li>
                    <li>Observe assigned areas and communicate concerns.</li>
                    <li>Keep clear records and contribute to shift handovers.</li>
                </ul>
            </div>

            <div class="modal-section">
                <h4>Eligibility &amp; Requirements</h4>
                <p class="modal-qual-text" id="modal-role-qual">Secondary education / Basic security training (details to be confirmed by ONN)</p>
            </div>

            <div class="modal-notice">
                <small>
                    <strong>Demonstration Notice:</strong> This profile represents a sample career position for recruitment journey preview. Official vacancies, compensation scales, shift allocations and eligibility criteria will be verified by ONN Security prior to actual hiring.
                </small>
            </div>
        </div>

        <div class="modal-footer">
            <button
                type="button"
                class="button secondary"
                id="modal-cancel-btn"
            >
                Close
            </button>
            <a
                class="button dark"
                id="modal-apply-link"
                href="<?= BASE_URL ?>/recruitment.html?role=0"
            >
                Apply Now ↗
            </a>
        </div>
    </div>
</div>

