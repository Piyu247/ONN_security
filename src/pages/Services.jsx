import React, { useState, useEffect } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { serviceFilterOptions } from '../data/services';

export default function Services() {
  const location = useLocation();
  const navigate = useNavigate();
  const [selectedFilter, setSelectedFilter] = useState('all');

  useEffect(() => {
    document.title = 'Services | ONN Security';
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) {
      metaDesc.setAttribute(
        'content',
        'Explore the support behind a considered security plan. Start with your site, then define the people, technology and responsibilities it needs.'
      );
    }
  }, []);

  // Handle URL hash changes
  useEffect(() => {
    if (location.hash) {
      const id = decodeURIComponent(location.hash.slice(1));
      const el = document.getElementById(id);
      if (el) {
        setTimeout(() => {
          el.scrollIntoView({ behavior: 'smooth' });
        }, 100);
      }
    }
  }, [location.hash]);

  const activeOption = serviceFilterOptions.find((opt) => opt.id === selectedFilter) || serviceFilterOptions[0];

  const handleFilterChange = (e) => {
    const val = e.target.value;
    setSelectedFilter(val);
    const option = serviceFilterOptions.find((opt) => opt.id === val);

    if (option && option.targetElementId) {
      navigate(`#${option.targetElementId}`, { replace: true });
      const el = document.getElementById(option.targetElementId);
      if (el) {
        setTimeout(() => {
          el.scrollIntoView({ behavior: 'smooth' });
          // If it's an accordion or chapter, expand checklist if applicable
          const expand = el.querySelector('details.service-expand');
          if (expand) expand.open = true;
        }, 80);
      }
    }
  };

  const handleResetFilter = () => {
    setSelectedFilter('all');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  return (
    <>
      <section className="page-intro">
        <div className="wrap">
          <div className="eyebrow">OUR SERVICES</div>
          <h1>Security services.</h1>
          <p>Choose a service. Explore the responsibilities and the environments it can support.</p>
        </div>
      </section>

      {/* Phase 4: Service Filter Selection Bar */}
      <section className="service-filter-section" aria-label="Service Filter">
        <div className="wrap service-filter-inner">
          <div className="filter-select-wrapper">
            <label htmlFor="service-select" className="filter-select-label">
              Filter by service:
            </label>
            <div className="select-container">
              <select
                id="service-select"
                className="service-dropdown-select"
                value={selectedFilter}
                onChange={handleFilterChange}
              >
                {serviceFilterOptions.map((opt) => (
                  <option key={opt.id} value={opt.id}>
                    {opt.label}
                  </option>
                ))}
              </select>
            </div>
            {selectedFilter !== 'all' && (
              <button
                type="button"
                className="filter-reset-btn"
                onClick={handleResetFilter}
                aria-label="Reset to all services"
              >
                Reset to all services ×
              </button>
            )}
          </div>

          {/* Active Filter Guidance / Status Feedback */}
          {selectedFilter !== 'all' && (
            <div className={`filter-status-box ${activeOption.requiresConfirmation ? 'status-pending' : ''}`} role="status">
              <div className="status-tag">
                {activeOption.requiresConfirmation ? 'PENDING CONFIRMATION' : 'ACTIVE SERVICE FILTER'}
              </div>
              <p className="status-text">{activeOption.statusNote}</p>
              {activeOption.requiresConfirmation && (
                <Link to="/contact.html?topic=General%20enquiry" className="button small dark">
                  Enquire about this capability ↗
                </Link>
              )}
            </div>
          )}
        </div>
      </section>

      <div aria-label="Service sections" className="wrap page-jumps">
        <a href="#guarding">Security personnel ↘</a>
        <a href="#electronic">Electronic security ↘</a>
        <a href="#facility">Manpower &amp; facility support ↘</a>
        <a href="#events">Personal &amp; event security ↘</a>
      </div>

      <section className="wrap section service-chapters">
        <article
          className={`service-chapter reveal ${activeOption.targetChapterId === 'guarding' ? 'chapter-focused' : ''}`}
          id="guarding"
        >
          <div className="service-lead">
            <div className="eyebrow">01 / SERVICE</div>
            <h2>Security personnel</h2>
            <p>
              From reception to the site perimeter, guarding brings a visible point of contact to the places people use
              every day. ONN lists security guards and supervisory support among its services.
            </p>
            <Link className="button dark" to="/contact.html?service=0">
              Discuss security personnel ↗
            </Link>
            <p className="service-use">
              <strong>Potential settings</strong>
              <br />
              Offices · Residential communities · Industrial &amp; logistics sites
            </p>
          </div>
          <details className="service-expand">
            <summary>
              Responsibilities &amp; enquiry checklist <span>+</span>
            </summary>
            <div className="service-detail">
              <h3>What the brief can cover</h3>
              <div className="duty">
                <h4>Access &amp; visitor support</h4>
                <p>Check entry permissions against the site’s instructions, guide visitors and keep movement records.</p>
              </div>
              <div className="duty">
                <h4>Observation &amp; reporting</h4>
                <p>Observe assigned areas, record concerns and pass information to the agreed site contact.</p>
              </div>
              <div className="duty">
                <h4>Supervision &amp; handovers</h4>
                <p>Clarify duties, coordinate the team and communicate outstanding matters between shifts.</p>
              </div>
              <div className="brief-note">
                <b>Bring to the conversation</b>
                <p>Share your access points, operating hours, visitor volumes and supervision needs.</p>
              </div>
            </div>
          </details>
        </article>

        <article
          className={`service-chapter reveal ${activeOption.targetChapterId === 'electronic' ? 'chapter-focused' : ''}`}
          id="electronic"
        >
          <div className="service-lead">
            <div className="eyebrow">02 / SERVICE</div>
            <h2>Electronic security</h2>
            <p>
              Cameras, access systems and alarms can support the people responsible for a site. ONN’s published
              offering includes CCTV, access control and fire-safety systems.
            </p>
            <Link className="button dark" to="/contact.html?service=1">
              Discuss electronic security ↗
            </Link>
            <p className="service-use">
              <strong>Potential settings</strong>
              <br />
              Offices · Retail &amp; hospitality · Residential communities
            </p>
          </div>
          <details className="service-expand">
            <summary>
              Responsibilities &amp; enquiry checklist <span>+</span>
            </summary>
            <div className="service-detail">
              <h3>What the brief can cover</h3>
              <div className="duty">
                <h4>CCTV &amp; monitoring</h4>
                <p>
                  Discuss the areas to be viewed, image detail, lighting conditions and authorised access to recordings.
                </p>
              </div>
              <div className="duty">
                <h4>Access control</h4>
                <p>Define who should enter each area and how permissions are issued, reviewed and withdrawn.</p>
              </div>
              <div className="duty">
                <h4>Alarms &amp; maintenance</h4>
                <p>Discuss alert handling, system checks and maintenance scope alongside the equipment itself.</p>
              </div>
              <div className="brief-note">
                <b>Bring to the conversation</b>
                <p>Share existing systems, the areas of concern and whether you need a new installation or maintenance.</p>
              </div>
            </div>
          </details>
        </article>

        <article
          className={`service-chapter reveal ${activeOption.targetChapterId === 'facility' ? 'chapter-focused' : ''}`}
          id="facility"
        >
          <div className="service-lead">
            <div className="eyebrow">03 / SERVICE</div>
            <h2>Manpower &amp; facility support</h2>
            <p>
              ONN lists housekeeping, attendants and facility-related staffing. Start with the tasks your premises
              need, then define responsibilities and working arrangements.
            </p>
            <Link className="button dark" to="/contact.html?service=2">
              Discuss manpower &amp; facility support ↗
            </Link>
            <p className="service-use">
              <strong>Potential settings</strong>
              <br />
              Offices · Hospitality · Education &amp; institutions
            </p>
          </div>
          <details className="service-expand">
            <summary>
              Responsibilities &amp; enquiry checklist <span>+</span>
            </summary>
            <div className="service-detail">
              <h3>What the brief can cover</h3>
              <div className="duty">
                <h4>Housekeeping support</h4>
                <p>Outline cleaning areas, task frequency, consumables and site-specific hygiene instructions.</p>
              </div>
              <div className="duty">
                <h4>Attendants &amp; site support</h4>
                <p>Identify reception, pantry or general support tasks and the appropriate reporting contact.</p>
              </div>
              <div className="duty">
                <h4>Coordination</h4>
                <p>Agree working hours, task boundaries, handovers and how service feedback will be discussed.</p>
              </div>
              <div className="brief-note">
                <b>Bring to the conversation</b>
                <p>Share your site size, task list, working hours and any specialist requirements.</p>
              </div>
            </div>
          </details>
        </article>

        <article
          className={`service-chapter reveal ${activeOption.targetChapterId === 'events' ? 'chapter-focused' : ''}`}
          id="events"
        >
          <div className="service-lead">
            <div className="eyebrow">04 / SERVICE</div>
            <h2>Personal &amp; event security</h2>
            <p>
              ONN advertises security marshals, bouncers and personal protection. Discuss your event or individual
              requirements, schedule and specific venue concerns.
            </p>
            <Link className="button dark" to="/contact.html?service=3">
              Discuss event or personal security ↗
            </Link>
            <p className="service-use">
              <strong>Potential settings</strong>
              <br />
              Events · Commercial functions · Individual protection requirements
            </p>
          </div>
          <details className="service-expand">
            <summary>
              Responsibilities &amp; enquiry checklist <span>+</span>
            </summary>
            <div className="service-detail">
              <h3>What the brief can cover</h3>
              <div className="duty">
                <h4>Event entry &amp; marshals</h4>
                <p>Plan entry flow, manage queues and coordinate with local organisers and venue management.</p>
              </div>
              <div className="duty">
                <h4>Premises &amp; perimeter</h4>
                <p>Support designated restricted zones and maintain clear lines of communication throughout the event.</p>
              </div>
              <div className="duty">
                <h4>Personal protection</h4>
                <p>Discuss specific individual concerns, timing, routes and reporting requirements directly with ONN.</p>
              </div>
              <div className="brief-note">
                <b>Bring to the conversation</b>
                <p>Share event dates, venues, anticipated attendance and specific coordination needs.</p>
              </div>
            </div>
          </details>
        </article>
      </section>

      <section className="approach">
        <div className="wrap">
          <div className="eyebrow light">FROM ENQUIRY TO SCOPE</div>
          <h2>
            Make the requirement clear.<br />
            Then agree the detail.
          </h2>
          <div className="three-cols">
            <div>
              <span className="step-number">01</span>
              <h3>Describe your site</h3>
              <p>Share the setting, daily activity, present arrangements and priorities.</p>
            </div>
            <div>
              <span className="step-number">02</span>
              <h3>Review the requirement</h3>
              <p>Discuss duties, systems, working hours and whether a site visit is needed.</p>
            </div>
            <div>
              <span className="step-number">03</span>
              <h3>Confirm the scope</h3>
              <p>Agree the service, responsibilities, commercial terms and start arrangements with ONN.</p>
            </div>
          </div>
        </div>
      </section>

      <section className="wrap section faq-section">
        <div>
          <div className="eyebrow">USEFUL TO KNOW</div>
          <h2>Before you enquire.</h2>
        </div>
        <div className="faq-list">
          <details>
            <summary>
              Can guarding and electronic systems be discussed together?
              <span aria-hidden="true" className="plus">+</span>
            </summary>
            <div className="faq-answer">
              <p>
                Yes. Include both in your brief so that site duties, system access and alert-handling responsibilities
                can be considered together. Final availability and integration scope must be confirmed by ONN.
              </p>
            </div>
          </details>

          <details>
            <summary>
              What determines the service quotation?
              <span aria-hidden="true" className="plus">+</span>
            </summary>
            <div className="faq-answer">
              <p>
                The location, number of posts or tasks, working hours, supervision and any equipment or specialist
                requirements all help define the scope. Request a site-specific quotation.
              </p>
            </div>
          </details>

          <details>
            <summary>
              Can an existing system be reviewed?
              <span aria-hidden="true" className="plus">+</span>
            </summary>
            <div className="faq-answer">
              <p>
                Describe the equipment already installed and the issue you want to address. Compatibility, repair work,
                replacement parts and maintenance exclusions require assessment.
              </p>
            </div>
          </details>
        </div>
      </section>

      <section className="mini-cta">
        <div className="wrap">
          <h2>A clear brief is the first step.</h2>
          <Link className="button" to="/contact.html">
            Discuss your requirements ↗
          </Link>
        </div>
      </section>

      <div className="source-note wrap">
        Company information checked against{' '}
        <a href="https://www.onnsecurity.com/" rel="noopener noreferrer" target="_blank">
          ONN’s published website ↗
        </a>
        . Final service and product scope is confirmed directly with ONN.
      </div>

      <section className="wrap section sector-list" id="environments">
        <div className="section-heading">
          <div>
            <div className="eyebrow">SERVICE APPLICATIONS</div>
            <h2>Find your environment.</h2>
            <p>Potential use cases, not a list of ONN clients or completed projects.</p>
          </div>
        </div>

        <details className="environment-detail">
          <summary>Corporate &amp; commercial</summary>
          <article className="sector-row reveal">
            <div>
              <span className="editorial-number">01</span>
              <h2>Corporate &amp; commercial</h2>
              <p className="sector-tagline">A welcome that works with access control.</p>
            </div>
            <div>
              <p>Offices balance a professional visitor experience with controlled movement through shared and restricted areas.</p>
              <div className="sector-columns">
                <div>
                  <h3>Typical priorities</h3>
                  <p>Unverified visitors, busy arrival periods and unclear out-of-hours access.</p>
                </div>
                <div>
                  <h3>Support to discuss</h3>
                  <p>Reception support, visitor records, agreed access permissions and incident communication.</p>
                </div>
              </div>
              <details className="sector-brief">
                <summary>
                  What to include in your enquiry <span aria-hidden="true" className="plus">+</span>
                </summary>
                <p>Number of entrances, tenant arrangements, visitor volume and operating hours.</p>
              </details>
              <Link className="inline-link" to="/contact.html?industry=0">
                Discuss this environment ↗
              </Link>
            </div>
          </article>
        </details>

        <details className="environment-detail">
          <summary>Industrial &amp; logistics</summary>
          <article className="sector-row reveal">
            <div>
              <span className="editorial-number">02</span>
              <h2>Industrial &amp; logistics</h2>
              <p className="sector-tagline">Clarity across people, vehicles and goods.</p>
            </div>
            <div>
              <p>Factories and warehouses combine staff shifts, contractor visits and delivery schedules.</p>
              <div className="sector-columns">
                <div>
                  <h3>Typical priorities</h3>
                  <p>Congested entry points, movement records and handovers across shifts.</p>
                </div>
                <div>
                  <h3>Support to discuss</h3>
                  <p>Gate duties, agreed vehicle procedures, site observation and supervisory coordination.</p>
                </div>
              </div>
              <details className="sector-brief">
                <summary>
                  What to include in your enquiry <span aria-hidden="true" className="plus">+</span>
                </summary>
                <p>Shift patterns, loading activity, contractor access and existing CCTV.</p>
              </details>
              <Link className="inline-link" to="/contact.html?industry=1">
                Discuss this environment ↗
              </Link>
            </div>
          </article>
        </details>

        <details className="environment-detail">
          <summary>Residential communities</summary>
          <article className="sector-row reveal">
            <div>
              <span className="editorial-number">03</span>
              <h2>Residential communities</h2>
              <p className="sector-tagline">Everyday access. Considered attention.</p>
            </div>
            <div>
              <p>Residential communities need to accommodate residents, guests, delivery teams and service providers.</p>
              <div className="sector-columns">
                <div>
                  <h3>Typical priorities</h3>
                  <p>Visitor authorisation, shared-area concerns and communication with the managing committee.</p>
                </div>
                <div>
                  <h3>Support to discuss</h3>
                  <p>Gatekeeping, visitor guidance, observation of common areas and clear escalation contacts.</p>
                </div>
              </div>
              <details className="sector-brief">
                <summary>
                  What to include in your enquiry <span aria-hidden="true" className="plus">+</span>
                </summary>
                <p>Access points, resident arrangements, visitor process and required hours.</p>
              </details>
              <Link className="inline-link" to="/contact.html?industry=2">
                Discuss this environment ↗
              </Link>
            </div>
          </article>
        </details>

        <details className="environment-detail">
          <summary>Retail &amp; hospitality</summary>
          <article className="sector-row reveal">
            <div>
              <span className="editorial-number">04</span>
              <h2>Retail &amp; hospitality</h2>
              <p className="sector-tagline">A reassuring presence in busy public spaces.</p>
            </div>
            <div>
              <p>Shops, commercial complexes and hospitality premises need support that respects the customer experience.</p>
              <div className="sector-columns">
                <div>
                  <h3>Typical priorities</h3>
                  <p>Variable footfall, deliveries and the separation of public and staff-only spaces.</p>
                </div>
                <div>
                  <h3>Support to discuss</h3>
                  <p>Entry assistance, observation, reporting and coordination with venue staff.</p>
                </div>
              </div>
              <details className="sector-brief">
                <summary>
                  What to include in your enquiry <span aria-hidden="true" className="plus">+</span>
                </summary>
                <p>Peak periods, venue layout, delivery access and event activity.</p>
              </details>
              <Link className="inline-link" to="/contact.html?industry=3">
                Discuss this environment ↗
              </Link>
            </div>
          </article>
        </details>

        <details className="environment-detail">
          <summary>Education &amp; institutions</summary>
          <article className="sector-row reveal">
            <div>
              <span className="editorial-number">05</span>
              <h2>Education &amp; institutions</h2>
              <p className="sector-tagline">Support for a structured campus day.</p>
            </div>
            <div>
              <p>Campuses bring together students, staff, parents, visitors and service teams.</p>
              <div className="sector-columns">
                <div>
                  <h3>Typical priorities</h3>
                  <p>Arrival and departure peaks, visitor identification and access to designated areas.</p>
                </div>
                <div>
                  <h3>Support to discuss</h3>
                  <p>Gate support, visitor checks against campus instructions and communication with administration.</p>
                </div>
              </div>
              <details className="sector-brief">
                <summary>
                  What to include in your enquiry <span aria-hidden="true" className="plus">+</span>
                </summary>
                <p>Campus entry rules, daily timings and the designated safeguarding or site contact.</p>
              </details>
              <Link className="inline-link" to="/contact.html?industry=4">
                Discuss this environment ↗
              </Link>
            </div>
          </article>
        </details>

        <details className="environment-detail">
          <summary>Events &amp; gatherings</summary>
          <article className="sector-row reveal">
            <div>
              <span className="editorial-number">06</span>
              <h2>Events &amp; gatherings</h2>
              <p className="sector-tagline">Plan for people before the doors open.</p>
            </div>
            <div>
              <p>Events concentrate arrivals, departures and guest movement into a short period.</p>
              <div className="sector-columns">
                <div>
                  <h3>Typical priorities</h3>
                  <p>Queues, restricted areas and coordination between the organiser and venue.</p>
                </div>
                <div>
                  <h3>Support to discuss</h3>
                  <p>Marshal support, controlled entry, guest guidance and agreed reporting arrangements.</p>
                </div>
              </div>
              <details className="sector-brief">
                <summary>
                  What to include in your enquiry <span aria-hidden="true" className="plus">+</span>
                </summary>
                <p>Event date, venue, expected attendance, schedule and organiser contact.</p>
              </details>
              <Link className="inline-link" to="/contact.html?industry=5">
                Discuss this environment ↗
              </Link>
            </div>
          </article>
        </details>
      </section>
    </>
  );
}
