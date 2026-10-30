import React, { useState, useEffect, useRef } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { serviceCategories } from '../data/services';

export default function Navbar() {
  const [menuOpen, setMenuOpen] = useState(false);
  const [servicesOpen, setServicesOpen] = useState(false);
  const [activePanel, setActivePanel] = useState('guarding');
  const location = useLocation();
  const detailsRef = useRef(null);

  // Close menus on route change
  useEffect(() => {
    setMenuOpen(false);
    setServicesOpen(false);
  }, [location.pathname]);

  // Handle escape key to close menu/dropdown
  useEffect(() => {
    const handleKeyDown = (e) => {
      if (e.key === 'Escape') {
        if (menuOpen) setMenuOpen(false);
        if (servicesOpen) setServicesOpen(false);
      }
    };
    document.addEventListener('keydown', handleKeyDown);
    return () => document.removeEventListener('keydown', handleKeyDown);
  }, [menuOpen, servicesOpen]);

  // Handle click outside services dropdown
  useEffect(() => {
    const handleClickOutside = (e) => {
      if (detailsRef.current && !detailsRef.current.contains(e.target)) {
        setServicesOpen(false);
      }
    };
    document.addEventListener('click', handleClickOutside);
    return () => document.removeEventListener('click', handleClickOutside);
  }, []);

  const isCurrent = (path) => {
    const p = location.pathname;
    if (path === '/' && (p === '/' || p === '/index.html')) return 'page';
    if (path === p) return 'page';
    return undefined;
  };

  return (
    <>
      <a className="skip" href="#main">Skip to content</a>
      <div className="utility">
        <div className="wrap">
          <span>ONN Security &amp; Intelligence Solutions Pvt. Ltd.</span>
          <span>
            Talegaon Dabhade, Pune <i />{' '}
            <Link to="/careers.html">Build your career with ONN ↗</Link>
          </span>
        </div>
      </div>
      <header>
        <div className="wrap nav">
          <Link aria-label="ONN Security home" to="/">
            <img alt="ONN - Redefining Security" className="logo" height="80" src="/assets/logo.png" width="100" />
          </Link>

          <nav aria-label="Main navigation" id="navigation" className={menuOpen ? 'open' : ''}>
            <details
              ref={detailsRef}
              className="services-menu"
              open={servicesOpen}
              onToggle={(e) => setServicesOpen(e.currentTarget.open)}
            >
              <summary>
                Services <span aria-hidden="true">⌄</span>
              </summary>
              <div className="services-dropdown mega-library">
                <div className="mega-index" aria-label="Service categories">
                  {serviceCategories.map((cat) => (
                    <button
                      key={cat.id}
                      type="button"
                      data-service-panel={cat.id}
                      aria-controls={`mega-${cat.id}`}
                      aria-expanded={activePanel === cat.id}
                      onClick={() => setActivePanel(cat.id)}
                    >
                      {cat.name}
                    </button>
                  ))}
                </div>

                <div className="mega-panels">
                  {serviceCategories.map((cat) => (
                    <section
                      key={cat.id}
                      id={`mega-${cat.id}`}
                      className="mega-panel"
                      hidden={activePanel !== cat.id}
                    >
                      <h2>{cat.name}</h2>
                      <p>{cat.summary}</p>
                      {cat.links.map((link, idx) => (
                        <Link
                          key={idx}
                          to={`/services.html#${link.anchor}`}
                          onClick={() => setServicesOpen(false)}
                        >
                          {link.label}
                        </Link>
                      ))}
                      <small>Potential settings: {cat.settings}</small>
                      <Link
                        to={`/services.html${cat.hash}`}
                        className="mega-more"
                        onClick={() => setServicesOpen(false)}
                      >
                        Explore this service →
                      </Link>
                    </section>
                  ))}
                </div>

                <div className="mega-footer">
                  <Link to="/services.html" onClick={() => setServicesOpen(false)}>
                    All services →
                  </Link>
                  <Link to="/services.html#environments" onClick={() => setServicesOpen(false)}>
                    Browse potential environments →
                  </Link>
                </div>
              </div>
            </details>

            <Link to="/products.html" aria-current={isCurrent('/products.html')}>
              Products
            </Link>
            <Link to="/careers.html" aria-current={isCurrent('/careers.html')}>
              Careers
            </Link>
            <Link to="/about.html" aria-current={isCurrent('/about.html')}>
              About us
            </Link>
          </nav>

          <Link className="button small" to="/contact.html">
            Let’s talk security <span>↗</span>
          </Link>

          <button
            aria-controls="navigation"
            aria-expanded={menuOpen}
            aria-label={menuOpen ? 'Close navigation' : 'Open navigation'}
            className="menu"
            onClick={() => setMenuOpen(!menuOpen)}
          >
            {menuOpen ? '×' : '☰'}
          </button>
        </div>
      </header>
    </>
  );
}

