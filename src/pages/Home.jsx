import React, { useEffect, useRef, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import GroupFactsSection from '../components/GroupFactsSection';

export default function Home() {
  const videoRef = useRef(null);
  const navigate = useNavigate();
  const [openDetail, setOpenDetail] = useState(null);

  useEffect(() => {
    document.title = 'ONN Security | People. Prepared. Protection.';
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) {
      metaDesc.setAttribute('content', 'Security is personal. Bring people, premises and peace of mind together with ONN.');
    }
  }, []);

  useEffect(() => {
    const video = videoRef.current;
    if (!video) return;

    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const applyMotionPreference = () => {
      video.muted = true;
      video.loop = true;
      if (motion.matches) {
        video.autoplay = false;
        video.pause();
      } else {
        video.autoplay = true;
        video.play().catch(() => {});
      }
    };

    motion.addEventListener('change', applyMotionPreference);
    applyMotionPreference();

    return () => {
      motion.removeEventListener('change', applyMotionPreference);
      video.pause();
    };
  }, []);

  const handleEnquire = (topic) => {
    navigate(`/contact.html?topic=${encodeURIComponent(topic)}`);
  };

  const handleToggle = (index) => {
    setOpenDetail((prev) => (prev === index ? null : index));
  };

  return (
    <>
      <section className="hero">
        <video
          ref={videoRef}
          aria-label="Illustrative stock footage of security guards managing a site entrance"
          autoPlay
          className="hero-img"
          id="hero-video"
          loop
          muted
          playsInline
          poster="/assets/guards-wide.jpg"
          preload="metadata"
        >
          <source src="/assets/guards-wide.mp4" type="video/mp4" />
        </video>
        <div className="hero-shade" />
        <div className="wrap hero-inner">
          <div className="eyebrow light">
            <span /> PEOPLE. PREPARED. PROTECTION.
          </div>
          <h1>
            Confidence.<br />At every <em>step</em>
          </h1>
          <p>Security is personal. Bring people, premises and peace of mind together with ONN.</p>
          <div className="actions">
            <Link className="button" to="/contact.html">
              Discuss your requirements <span>↗</span>
            </Link>
            <Link className="text-link" to="/services.html">
              Explore our solutions <span>↓</span>
            </Link>
          </div>
        </div>
        <div className="side-label">ALWAYS MOVING FORWARD.</div>
        <span className="stock-caption">Illustrative stock footage · Not an ONN site</span>
      </section>

      {/* Phase 2: Group Facts and Figures with India Map */}
      <GroupFactsSection />

      {/* Primary Services Overview Section */}
      <section className="section wrap" id="solutions">
        <div className="section-heading reveal">
          <div>
            <div className="eyebrow">01 / OUR SOLUTIONS</div>
            <h2>Our services.</h2>
          </div>
        </div>
        <div className="solution-grid reveal">
          <div className="solution-visual">
            <img alt="ONN security team standing together" loading="lazy" src="/assets/other.jpg" />
            <div>
              <span>HUMAN VIGILANCE</span>
              <h3>
                A visible presence.<br />A considered approach.
              </h3>
            </div>
          </div>
          <div className="solution-list">
            <details open={openDetail === 0} onToggle={(e) => e.target.open && handleToggle(0)}>
              <summary onClick={(e) => { e.preventDefault(); handleToggle(0); }}>
                <span className="number">01</span>
                <h3>Security personnel</h3>
                <span className="plus">{openDetail === 0 ? '−' : '+'}</span>
              </summary>
              <div className="detail-body">
                <p>Explore security guarding, on-site supervision and marshal services for your premises or event.</p>
                <button
                  type="button"
                  className="inline-link"
                  data-enquire="Security personnel"
                  onClick={() => handleEnquire('Security personnel')}
                >
                  Discuss personnel requirements ↗
                </button>
              </div>
            </details>

            <details open={openDetail === 1} onToggle={(e) => e.target.open && handleToggle(1)}>
              <summary onClick={(e) => { e.preventDefault(); handleToggle(1); }}>
                <span className="number">02</span>
                <h3>Electronic security</h3>
                <span className="plus">{openDetail === 1 ? '−' : '+'}</span>
              </summary>
              <div className="detail-body">
                <p>Discuss CCTV, fire alarm and access control system requirements alongside your physical security needs.</p>
                <Link className="inline-link" to="/products.html">
                  Explore security systems ↗
                </Link>
              </div>
            </details>

            <details open={openDetail === 2} onToggle={(e) => e.target.open && handleToggle(2)}>
              <summary onClick={(e) => { e.preventDefault(); handleToggle(2); }}>
                <span className="number">03</span>
                <h3>Manpower &amp; facility support</h3>
                <span className="plus">{openDetail === 2 ? '−' : '+'}</span>
              </summary>
              <div className="detail-body">
                <p>Connect with ONN about manpower and housekeeping support, with requirements shaped around your site.</p>
                <button
                  type="button"
                  className="inline-link"
                  data-enquire="Manpower and facility support"
                  onClick={() => handleEnquire('Manpower and facility support')}
                >
                  Discuss support requirements ↗
                </button>
              </div>
            </details>

            <details open={openDetail === 3} onToggle={(e) => e.target.open && handleToggle(3)}>
              <summary onClick={(e) => { e.preventDefault(); handleToggle(3); }}>
                <span className="number">04</span>
                <h3>Personal &amp; event security</h3>
                <span className="plus">{openDetail === 3 ? '−' : '+'}</span>
              </summary>
              <div className="detail-body">
                <p>Enquire about personal bodyguards, security marshals and bouncers for your protection needs.</p>
                <button
                  type="button"
                  className="inline-link"
                  data-enquire="Personal and event security"
                  onClick={() => handleEnquire('Personal and event security')}
                >
                  Plan your security ↗
                </button>
              </div>
            </details>
          </div>
        </div>
      </section>

      <section className="careers wrap reveal" id="careers">
        <div className="career-image">
          <img alt="Security personnel in formation" loading="lazy" src="/assets/other.jpg" />
          <div className="photo-label">THE PEOPLE BEHIND THE PROTECTION</div>
        </div>
        <div className="career-copy">
          <div className="eyebrow">04 / CAREERS AT ONN</div>
          <h2>
            Bring your purpose.<br />
            <span>Find your place.</span>
          </h2>
          <p>Interested in a role in security or site support? Introduce yourself and explore opportunities with ONN.</p>
          <div className="role-tags">
            <span>Security personnel</span>
            <span>Supervision</span>
            <span>Site support</span>
          </div>
          <Link className="button dark" to="/careers.html">
            Explore careers <span>↗</span>
          </Link>
          <small>Career interests shown, not confirmed vacancies.</small>
        </div>
      </section>

      <section className="mini-cta">
        <div className="wrap">
          <h2>Let’s find your next step.</h2>
          <Link className="button" to="/contact.html">
            Talk to ONN ↗
          </Link>
        </div>
      </section>
    </>
  );
}
