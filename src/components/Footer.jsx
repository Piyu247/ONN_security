import React from 'react';
import { Link } from 'react-router-dom';

export default function Footer() {
  return (
    <>
      <footer>
        <div className="wrap footer-main">
          <div className="footer-brand">
            <img alt="ONN Security" height="68" src="/assets/logo.png" width="85" />
            <p>
              ONN Security and Intelligence
              <br />
              Solutions Pvt. Ltd.
            </p>
          </div>
          <div>
            <h4>Explore</h4>
            <Link to="/services.html">Our solutions</Link>
            <Link to="/products.html">Security systems</Link>
            <Link to="/careers.html">Careers</Link>
            <Link to="/services.html#environments">Service environments</Link>
            <Link to="/about.html">About ONN</Link>
            <Link to="/contact.html">Contact us</Link>
          </div>
          <div>
            <h4>Connect</h4>
            <a href="https://wa.me/917073528438" rel="noopener noreferrer" target="_blank">
              WhatsApp ↗
            </a>
            <a href="mailto:onnsecure1@gmail.com">Email ONN ↗</a>
            <a href="https://www.onnsecurity.com/" rel="noopener noreferrer" target="_blank">
              Current website ↗
            </a>
          </div>
          <div>
            <h4>Find us</h4>
            <p>
              Talegaon Dabhade
              <br />
              Pune, Maharashtra 410507
              <br />
              India
            </p>
          </div>
        </div>
        <div className="wrap footer-bottom">
          <span>© 2026 ONN Security. Website concept for review.</span>
          <span>
            Demo website · No live applications or payments ·{' '}
            <a href="/ASSET_CREDITS.txt" target="_blank" rel="noopener noreferrer">
              Sources &amp; footage licence
            </a>
          </span>
          <Link to="/policies.html">Policies &amp; demo information</Link>
        </div>
      </footer>

      <a
        aria-label="Chat with ONN on WhatsApp"
        className="floating-contact"
        href="https://wa.me/917073528438"
        rel="noopener noreferrer"
        target="_blank"
      >
        <svg aria-hidden="true" fill="none" stroke="currentColor" strokeWidth="1.6" viewBox="0 0 24 24">
          <path d="M20 11.5a8 8 0 0 1-11.9 7L4 20l1.4-4.2A8 8 0 1 1 20 11.5Z" />
          <path d="M9 8c-2 2 4 8 6 5l-2-1-1 1-2-2 1-1Z" />
        </svg>
        <span>Let’s talk</span>
      </a>
    </>
  );
}

