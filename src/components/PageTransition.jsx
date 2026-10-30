import React from 'react';

export default function PageTransition({ active, message = 'Loading page' }) {
  if (!active) return null;

  return (
    <div className="route-feedback" role="status" aria-live="polite">
      <span className="security-grid" aria-hidden="true" />
      <span className="security-scan" aria-hidden="true" />
      <span className="security-mark" aria-hidden="true">
        <svg viewBox="0 0 80 90" fill="none">
          <path className="shield-outline" d="M40 5 70 17v27c0 18-14 31-30 40C24 75 10 62 10 44V17Z" />
          <path className="shield-check" d="m25 43 10 10 22-24" />
        </svg>
      </span>
      <span className="route-message sr-only">{message}</span>
    </div>
  );
}

