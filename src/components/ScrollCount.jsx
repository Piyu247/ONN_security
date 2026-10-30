import React from 'react';

function formatIndianNumber(num) {
  const parts = Math.floor(num).toString().split('.');
  let lastThree = parts[0].substring(parts[0].length - 3);
  const otherNumbers = parts[0].substring(0, parts[0].length - 3);
  if (otherNumbers !== '') {
    lastThree = ',' + lastThree;
  }
  return otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ',') + lastThree;
}

export default function ScrollCount({
  target,
  progress = 0,
  start = 0,
  prefix = '',
  suffix = '',
  decimals = 0,
  formatIndian = false,
  isConfirmed = false,
  placeholder = 'Figures to be confirmed',
  showDemoFigures = false
}) {
  // If not confirmed and not in demo mode, show the placeholder cleanly
  if (!isConfirmed && !showDemoFigures) {
    return <span className="stat-unconfirmed">{placeholder}</span>;
  }

  // Calculate current value based on scroll progress (0.0 to 1.0)
  // Clamp progress between 0 and 1
  const clamped = Math.max(0, Math.min(1, progress));
  
  // Ease out cubic for a more natural progression
  const eased = 1 - Math.pow(1 - clamped, 3);
  const currentNumeric = start + (target - start) * eased;
  
  const formattedVal = decimals > 0 
    ? currentNumeric.toFixed(decimals) 
    : Math.round(currentNumeric);

  const displayString = formatIndian 
    ? formatIndianNumber(formattedVal) 
    : formattedVal.toLocaleString('en-IN');

  return (
    <span className="scroll-count-number">
      {prefix}
      {displayString}
      {suffix}
    </span>
  );
}

