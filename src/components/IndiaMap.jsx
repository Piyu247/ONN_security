import React from 'react';
import { indiaStatePaths } from '../data/indiaMapPaths';
import { mapMarkers } from '../data/companyFacts';

export default function IndiaMap({ scrollProgress = 0, className = '' }) {
  return (
    <div className={`india-map-container ${className}`}>
      <svg
        viewBox="0 0 612 696"
        preserveAspectRatio="xMidYMid meet"
        className="india-map-svg"
        aria-label="Vector map of India"
        role="img"
      >
        <defs>
          <filter id="marker-glow" x="-50%" y="-50%" width="200%" height="200%">
            <feDropShadow dx="0" dy="0" stdDeviation="2.5" floodColor="#c82f40" floodOpacity="0.5" />
          </filter>
        </defs>

        {/* State Boundaries - Monochrome & elegant */}
        <g className="india-states-group">
          {indiaStatePaths.map((state) => (
            <path
              key={state.id}
              id={`state-${state.id}`}
              d={state.d}
              className="state-path"
              aria-label={state.label}
            >
              <title>{state.label}</title>
            </path>
          ))}
        </g>

        {/* Dynamic Red Location Dots Driven by Scroll Progress */}
        <g className="india-markers-group" aria-hidden="true">
          {mapMarkers.map((marker) => {
            const isRevealed = scrollProgress >= marker.threshold;
            return (
              <g
                key={marker.id}
                className={`map-marker ${isRevealed ? 'revealed' : ''}`}
                style={{
                  transformOrigin: `${marker.x}px ${marker.y}px`,
                }}
              >
                {/* Outer pulsing ring */}
                <circle
                  cx={marker.x}
                  cy={marker.y}
                  r={8.5}
                  className="marker-pulse"
                />

                {/* Primary red dot */}
                <circle
                  cx={marker.x}
                  cy={marker.y}
                  r={4}
                  className="marker-dot"
                  filter="url(#marker-glow)"
                />
              </g>
            );
          })}
        </g>
      </svg>
    </div>
  );
}
