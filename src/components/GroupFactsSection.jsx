import React, { useState, useEffect, useRef } from 'react';
import IndiaMap from './IndiaMap';
import ScrollCount from './ScrollCount';
import { groupStatistics, groupFactsConfig } from '../data/companyFacts';

export default function GroupFactsSection() {
  const containerRef = useRef(null);
  const [scrollProgress, setScrollProgress] = useState(0);

  useEffect(() => {
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (motion.matches) {
      setScrollProgress(1);
      return;
    }

    let ticking = false;

    const handleScroll = () => {
      if (!ticking) {
        requestAnimationFrame(() => {
          if (!containerRef.current) {
            ticking = false;
            return;
          }

          const rect = containerRef.current.getBoundingClientRect();
          const totalDistance = rect.height - window.innerHeight;

          if (totalDistance <= 0) {
            setScrollProgress(1);
            ticking = false;
            return;
          }

          // When top of container enters viewport top: progress starts at 0
          // When bottom of container hits bottom of viewport: progress reaches 1
          const scrolled = -rect.top;
          const rawProgress = scrolled / totalDistance;
          const clamped = Math.max(0, Math.min(1, rawProgress));

          setScrollProgress(clamped);
          ticking = false;
        });
        ticking = true;
      }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', handleScroll, { passive: true });
    handleScroll();

    return () => {
      window.removeEventListener('scroll', handleScroll);
      window.removeEventListener('resize', handleScroll);
    };
  }, []);

  const leftStats = groupStatistics.filter((s) => s.column === 'left');
  const rightStats = groupStatistics.filter((s) => s.column === 'right');

  return (
    <section
      ref={containerRef}
      className="group-facts-track"
      id="group-facts"
      aria-label="Group Facts and Figures"
    >
      {/* Sticky Viewport Stage (releases naturally when section ends) */}
      <div className="facts-sticky-stage">
        
        {/* Layer 1: Background Animated India Map Layer */}
        <div className="facts-map-layer" aria-hidden="true">
          <IndiaMap scrollProgress={scrollProgress} className="facts-india-svg-wrap" />
        </div>

        {/* Layer 2: Foreground Website Content & Statistics Composition */}
        <div className="wrap facts-content-layer">
          
          {/* Header */}
          <div className="facts-header-block">
            <div className="eyebrow">NATIONAL FOOTPRINT &amp; SCALE</div>
            <h2 className="facts-title">Group Facts and Figures</h2>
            <p className="facts-desc">
              Pan-India presence, operational depth and disciplined service deployment.
            </p>
          </div>

          {/* Desktop/Tablet 2-Column Flanking Layout (3 on Left, 3 on Right of India Map) */}
          <div className="facts-flanking-layout">
            
            {/* Left Column Stats */}
            <div className="facts-flank-column facts-flank-left">
              {leftStats.map((stat) => (
                <div key={stat.id} className="stat-group">
                  <span className="stat-label">{stat.label}</span>
                  <div className="stat-value">
                    <ScrollCount
                      target={stat.targetValue}
                      progress={scrollProgress}
                      prefix={stat.prefix || ''}
                      suffix={stat.suffix || ''}
                      decimals={stat.decimals || 0}
                      formatIndian={Boolean(stat.formatIndian)}
                      isConfirmed={stat.isConfirmed}
                      placeholder={stat.placeholder}
                      showDemoFigures={groupFactsConfig.showDemoFigures}
                    />
                  </div>
                  <p className="stat-note">{stat.description}</p>
                </div>
              ))}
            </div>

            {/* Center Area Reserved for Dominant India Map */}
            <div className="facts-center-spacer" aria-hidden="true" />

            {/* Right Column Stats */}
            <div className="facts-flank-column facts-flank-right">
              {rightStats.map((stat) => (
                <div key={stat.id} className="stat-group">
                  <span className="stat-label">{stat.label}</span>
                  <div className="stat-value">
                    <ScrollCount
                      target={stat.targetValue}
                      progress={scrollProgress}
                      prefix={stat.prefix || ''}
                      suffix={stat.suffix || ''}
                      decimals={stat.decimals || 0}
                      formatIndian={Boolean(stat.formatIndian)}
                      isConfirmed={stat.isConfirmed}
                      placeholder={stat.placeholder}
                      showDemoFigures={groupFactsConfig.showDemoFigures}
                    />
                  </div>
                  <p className="stat-note">{stat.description}</p>
                </div>
              ))}
            </div>

          </div>

          {/* Footer Notice & Progress Indicator */}
          <div className="facts-footer-row">
            <div className="facts-notice">
              <span className="notice-badge">
                {groupFactsConfig.showDemoFigures ? 'ILLUSTRATIVE DEMO DATA — NOT VERIFIED COMPANY FIGURES' : 'DATA DISCLOSURE'}
              </span>
              <p>{groupFactsConfig.disclaimerText}</p>
            </div>
            <div className="facts-scroll-indicator" aria-hidden="true">
              <div 
                className="facts-scroll-bar" 
                style={{ width: `${Math.round(scrollProgress * 100)}%` }} 
              />
            </div>
          </div>

        </div>

      </div>
    </section>
  );
}
