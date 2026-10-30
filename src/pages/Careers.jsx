import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { sampleRoles } from '../data/companyFacts';

export default function Careers() {
  const [filter, setFilter] = useState('all');

  useEffect(() => {
    document.title = 'Careers | ONN Security';
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) {
      metaDesc.setAttribute(
        'content',
        'Explore the sample roles below and try the recruitment journey. Live openings, locations and eligibility will be supplied by ONN.'
      );
    }
  }, []);

  const visibleRoles = sampleRoles.filter((r) => filter === 'all' || r.team === filter);
  const count = visibleRoles.length;

  return (
    <>
      <section className="page-intro">
        <div className="wrap">
          <div className="eyebrow">CAREERS AT ONN</div>
          <h1>
            Your next chapter.<br />
            <em>A meaningful role.</em>
          </h1>
          <p>
            Explore the sample roles below and try the recruitment journey. Live openings, locations and eligibility
            will be supplied by ONN.
          </p>
        </div>
      </section>

      <section className="wrap section">
        <div className="listing-top">
          <div>
            <div className="eyebrow">EXPLORE OPPORTUNITIES</div>
            <h2>Find your starting point.</h2>
          </div>
          <label>
            Filter by team
            <select id="job-filter" value={filter} onChange={(e) => setFilter(e.target.value)}>
              <option value="all">All teams</option>
              <option value="Guarding">Guarding</option>
              <option value="Supervision">Supervision</option>
              <option value="Site support">Site support</option>
            </select>
          </label>
        </div>

        <p className="job-count" id="job-count" role="status">
          {count} sample {count === 1 ? 'role' : 'roles'}
        </p>
        <p className="demo-note">
          Demo vacancies for presentation only. These are not confirmed job offers or current openings.
        </p>

        {sampleRoles.map((role) => {
          const isHidden = filter !== 'all' && role.team !== filter;
          return (
            <article key={role.roleId} className="job-row" data-team={role.team} hidden={isHidden}>
              {/* Role Photo on the Left */}
              <div className="role-photo-container">
                <img
                  src={role.image}
                  alt={role.imageAlt || role.title}
                  className="role-photo"
                  loading="lazy"
                  onError={(e) => {
                    // Graceful fallback to prevent broken-image icon
                    e.target.style.display = 'none';
                  }}
                />
              </div>

              {/* Role Details in the Middle */}
              <div className="job-content">
                <span className="job-label">{role.teamLabel}</span>
                <h3>{role.title}</h3>
                <p>{role.description}</p>
                <ul className="content-list">
                  {role.duties.map((duty, idx) => (
                    <li key={idx}>{duty}</li>
                  ))}
                </ul>
                <small>Sample role · Location, pay, shifts and eligibility to be confirmed by ONN.</small>
              </div>

              {/* View & Apply Button Aligned on the Right */}
              <Link className="button dark" to={`/recruitment.html?role=${role.roleId}`}>
                View &amp; apply ↗
              </Link>
            </article>
          );
        })}
      </section>

      <section className="approach">
        <div className="wrap">
          <div className="eyebrow light">WORK WITH PURPOSE</div>
          <h2>
            Professionalism shows<br />
            in everyday actions.
          </h2>
          <div className="three-cols">
            <div>
              <h3>Be observant</h3>
              <p>Pay attention to your surroundings, follow instructions and communicate information clearly.</p>
            </div>
            <div>
              <h3>Be respectful</h3>
              <p>Work courteously with colleagues, visitors and site teams, even during busy periods.</p>
            </div>
            <div>
              <h3>Be dependable</h3>
              <p>Understand your assigned duties, keep accurate records and make handovers useful.</p>
            </div>
          </div>
        </div>
      </section>

      <section className="wrap section faq-section">
        <div>
          <div className="eyebrow">USEFUL TO KNOW</div>
          <h2>Your application journey.</h2>
        </div>
        <div className="faq-list">
          <details>
            <summary>
              How does the demonstration work?<span aria-hidden="true" className="plus">+</span>
            </summary>
            <div className="faq-answer">
              <p>
                Choose a sample role, enter sample details, optionally select a CV, then review and complete the
                demonstration. No information or file is sent.
              </p>
            </div>
          </details>

          <details>
            <summary>
              Are these current vacancies?<span aria-hidden="true" className="plus">+</span>
            </summary>
            <div className="faq-answer">
              <p>
                No. These roles illustrate the recruitment experience. ONN must confirm live openings, pay, locations,
                shifts and eligibility before recruitment begins.
              </p>
            </div>
          </details>

          <details>
            <summary>
              What should I prepare for a real application?<span aria-hidden="true" className="plus">+</span>
            </summary>
            <div className="faq-answer">
              <p>
                A concise CV with relevant experience and current contact details is a useful starting point. The
                production process should explain what documents are needed and how your information is handled before
                requesting them.
              </p>
            </div>
          </details>
        </div>
      </section>
    </>
  );
}
