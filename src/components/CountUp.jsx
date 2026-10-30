import React, { useState, useEffect } from 'react';

/**
 * Formats a number with Indian numbering commas (e.g. 15,000 or 1,50,000)
 */
function formatIndianNumber(num) {
  const parts = Math.floor(num).toString().split('.');
  let lastThree = parts[0].substring(parts[0].length - 3);
  const otherNumbers = parts[0].substring(0, parts[0].length - 3);
  if (otherNumbers !== '') {
    lastThree = ',' + lastThree;
  }
  return otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ',') + lastThree;
}

export default function CountUp({
  end,
  start = 0,
  duration = 1800,
  prefix = '',
  suffix = '',
  decimals = 0,
  formatIndian = false,
  startAnimation = false
}) {
  const [value, setValue] = useState(startAnimation ? start : end);

  useEffect(() => {
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (motion.matches || !startAnimation) {
      setValue(end);
      return;
    }

    let startTime = null;
    let frameId;

    const easeOutCubic = (t) => --t * t * t + 1;

    const step = (timestamp) => {
      if (!startTime) startTime = timestamp;
      const elapsed = timestamp - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const easedProgress = easeOutCubic(progress);
      const current = start + (end - start) * easedProgress;

      setValue(current);

      if (progress < 1) {
        frameId = requestAnimationFrame(step);
      } else {
        setValue(end);
      }
    };

    frameId = requestAnimationFrame(step);

    return () => cancelAnimationFrame(frameId);
  }, [startAnimation, end, start, duration]);

  const displayFormatted = () => {
    const formattedNum = decimals > 0 ? value.toFixed(decimals) : Math.round(value);
    if (formatIndian) {
      return formatIndianNumber(formattedNum);
    }
    return formattedNum.toLocaleString('en-IN');
  };

  return (
    <span className="count-up-number">
      {prefix}
      {displayFormatted()}
      {suffix}
    </span>
  );
}

