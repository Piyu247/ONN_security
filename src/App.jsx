import React, { useState, useEffect, useRef } from 'react';
import { Routes, Route, useLocation, Navigate } from 'react-router-dom';
import Navbar from './components/Navbar';
import Footer from './components/Footer';
import PageTransition from './components/PageTransition';

// Pages
import Home from './pages/Home';
import Services from './pages/Services';
import Products from './pages/Products';
import Careers from './pages/Careers';
import Recruitment from './pages/Recruitment';
import About from './pages/About';
import Contact from './pages/Contact';
import Policies from './pages/Policies';

export default function App() {
  const location = useLocation();
  const [transitioning, setTransitioning] = useState(false);
  const prevPathRef = useRef(location.pathname);
  const mainRef = useRef(null);

  useEffect(() => {
    // When pathname changes, trigger a subtle, snappy security-scan transition
    if (prevPathRef.current !== location.pathname) {
      prevPathRef.current = location.pathname;
      const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

      document.body.classList.add('route-loading');
      document.body.classList.add('route-pending');
      setTransitioning(true);

      // Handle smooth scroll or instant scroll
      if (!location.hash) {
        window.scrollTo(0, 0);
      }

      // Keep transition brief (250ms) to ensure snappy navigation
      const timer = setTimeout(() => {
        document.body.classList.remove('route-loading');
        document.body.classList.remove('route-pending');
        setTransitioning(false);

        // Manage focus for accessibility
        const h1 = mainRef.current?.querySelector('h1');
        if (h1) {
          h1.setAttribute('tabindex', '-1');
          h1.focus({ preventScroll: true });
        }
      }, motion.matches ? 0 : 250);

      return () => {
        clearTimeout(timer);
        document.body.classList.remove('route-loading');
        document.body.classList.remove('route-pending');
      };
    }
  }, [location.pathname]);

  // Handle scroll to hash anchors when location.hash changes
  useEffect(() => {
    if (location.hash) {
      const id = decodeURIComponent(location.hash.slice(1));
      const target = document.getElementById(id);
      if (target) {
        setTimeout(() => {
          const top = target.getBoundingClientRect().top + window.scrollY - 110;
          window.scrollTo({ top, behavior: 'smooth' });
        }, 100);
      }
    }
  }, [location.hash, location.pathname]);

  // Reveal on scroll observer for .reveal elements
  useEffect(() => {
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if ('IntersectionObserver' in window && !motion.matches) {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((e) => {
            if (e.isIntersecting) {
              e.target.classList.remove('reveal-pending');
              observer.unobserve(e.target);
            }
          });
        },
        { threshold: 0.08 }
      );

      const elements = document.querySelectorAll('.reveal');
      elements.forEach((el) => {
        if (el.getBoundingClientRect().top > window.innerHeight) {
          el.classList.add('reveal-pending');
          observer.observe(el);
        }
      });

      return () => observer.disconnect();
    }
  }, [location.pathname]);

  return (
    <>
      <Navbar />
      <PageTransition active={transitioning} />
      <main id="main" ref={mainRef}>
        <Routes>
          {/* Home */}
          <Route path="/" element={<Home />} />
          <Route path="/index.html" element={<Home />} />

          {/* Services */}
          <Route path="/services.html" element={<Services />} />

          {/* Products */}
          <Route path="/products.html" element={<Products />} />

          {/* Careers */}
          <Route path="/careers.html" element={<Careers />} />

          {/* Recruitment */}
          <Route path="/recruitment.html" element={<Recruitment />} />

          {/* About */}
          <Route path="/about.html" element={<About />} />

          {/* Contact */}
          <Route path="/contact.html" element={<Contact />} />

          {/* Policies */}
          <Route path="/policies.html" element={<Policies />} />

          {/* Industries redirect -> Services #environments */}
          <Route
            path="/industries.html"
            element={<Navigate to="/services.html#environments" replace />}
          />

          {/* Fallback to Home */}
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </main>
      <Footer />
    </>
  );
}

