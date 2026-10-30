import React, { useEffect } from 'react';
import { Link } from 'react-router-dom';

export default function About() {
  useEffect(() => {
    document.title = 'About us | ONN Security';
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) {
      metaDesc.setAttribute(
        'content',
        'ONN Security and Intelligence Solutions Pvt. Ltd. brings security and site-support services together from Talegaon Dabhade, Pune.'
      );
    }
  }, []);

  return (
    <>
      <section className="page-intro">
        <div className="wrap">
          <div className="eyebrow">ABOUT ONN</div>
          <h1>
            People. Prepared.<br />
            <em>Protection.</em>
          </h1>
          <p>
            ONN Security and Intelligence Solutions Pvt. Ltd. brings security and site-support services together from
            Talegaon Dabhade, Pune.
          </p>
        </div>
      </section>

      <section className="wrap section about-grid">
        <figure>
          <img alt="Security personnel pictured on ONN’s published website" loading="lazy" src="/assets/other.jpg" />
          <figcaption>From ONN’s published company gallery.</figcaption>
        </figure>
        <div>
          <div className="eyebrow">THE PEOPLE BEHIND THE NAME</div>
          <h2>
            A service built<br />
            around responsibility.
          </h2>
          <p>
            ONN’s published company story places integrity, professional conduct and understanding customer requirements
            at the centre of its approach.
          </p>
          <p>
            Its service listings span security personnel and supervision, electronic security, manpower support and
            event protection. The right starting point is a conversation about your people, premises and day-to-day
            operations.
          </p>
          <Link className="inline-link" to="/services.html">
            Explore the service areas ↗
          </Link>
        </div>
      </section>

      <section className="approach">
        <div className="wrap">
          <div className="eyebrow light">OPERATING PHILOSOPHY</div>
          <h2>
            Conduct matters.<br />
            Communication matters.
          </h2>
          <div className="three-cols">
            <div>
              <h3>Integrity</h3>
              <p>Responsible conduct and dependable service are central themes in ONN’s stated philosophy.</p>
            </div>
            <div>
              <h3>Respect</h3>
              <p>ONN describes a commitment to respectful customer relationships and a workplace free from discrimination.</p>
            </div>
            <div>
              <h3>Understanding</h3>
              <p>Customer needs and clearly defined responsibilities give a service engagement its direction.</p>
            </div>
          </div>
        </div>
      </section>

      <section className="wrap section about-grid">
        <div>
          <div className="eyebrow">START WITH THE SITE</div>
          <h2>
            A brief that reflects<br />
            your working day.
          </h2>
        </div>
        <div>
          <p>
            A useful security conversation goes beyond a headcount. It covers how the site is used, when it is busiest,
            who needs access and how information should reach the right person.
          </p>
          <p>
            Bring your priorities and current arrangements. Confirm service availability, deployment details and
            commercial terms directly with ONN before making a commitment.
          </p>
          <Link className="inline-link" to="/services.html#environments">
            Service environments
          </Link>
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
    </>
  );
}

