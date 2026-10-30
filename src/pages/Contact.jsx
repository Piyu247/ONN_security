import React, { useState, useEffect } from 'react';
import { useSearchParams } from 'react-router-dom';

const choices = [
  'Security personnel',
  'Electronic security',
  'Manpower and facility support',
  'Personal and event security'
];

const industries = [
  'Corporate and commercial',
  'Industrial and logistics',
  'Residential communities',
  'Retail and hospitality',
  'Education and institutions',
  'Events and gatherings'
];

export default function Contact() {
  const [searchParams] = useSearchParams();

  const [formData, setFormData] = useState({
    name: '',
    email: '',
    interest: 'General enquiry',
    message: ''
  });

  const [formStatus, setFormStatus] = useState('');

  useEffect(() => {
    document.title = 'Contact us | ONN Security';
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) {
      metaDesc.setAttribute(
        'content',
        'For service enquiries, system requirements or careers, start a conversation with ONN.'
      );
    }
  }, []);

  useEffect(() => {
    let initialInterest = 'General enquiry';
    const topicParam = searchParams.get('topic');
    const serviceParam = searchParams.get('service');
    const industryParam = searchParams.get('industry');

    const validOptions = [
      'Security personnel',
      'Electronic security',
      'Manpower and facility support',
      'Personal and event security',
      'CCTV systems',
      'Fire alarm systems',
      'Career enquiry',
      'Access control systems',
      'System maintenance',
      'General enquiry'
    ];

    if (topicParam && validOptions.includes(topicParam)) {
      initialInterest = topicParam;
    } else if (serviceParam !== null && choices[Number(serviceParam)]) {
      initialInterest = choices[Number(serviceParam)];
    }

    let initialMessage = '';
    if (industryParam !== null && industries[Number(industryParam)]) {
      initialMessage = 'I would like to discuss ' + industries[Number(industryParam)].toLowerCase() + ' requirements.';
    }

    setFormData((prev) => ({
      ...prev,
      interest: initialInterest,
      message: initialMessage || prev.message
    }));
  }, [searchParams]);

  const handleSubmit = (e) => {
    e.preventDefault();
    setFormStatus(
      'Preview complete. No enquiry was sent or stored. Please use the direct contact links to reach ONN.'
    );
  };

  return (
    <>
      <section className="page-intro">
        <div className="wrap">
          <div className="eyebrow">CONTACT ONN</div>
          <h1>
            Let’s talk about<br />
            <em>what matters.</em>
          </h1>
          <p>For service enquiries, system requirements or careers, start a conversation with ONN.</p>
        </div>
      </section>

      <section className="contact section" id="contact">
        <div className="wrap contact-grid">
          <div>
            <div className="eyebrow light">LET’S START A CONVERSATION</div>
            <h2>
              What matters to you<br />
              matters to <em>us.</em>
            </h2>
            <p>
              Tell us about your premises, people or project.<br />
              Let’s explore the next step together.
            </p>
            <div className="contact-links">
              <a href="tel:+918048046850">080 4804 6850 ↗</a>
              <a href="mailto:onnsecure1@gmail.com">onnsecure1@gmail.com ↗</a>
            </div>
            <div className="contact-brief">
              <h3>A helpful enquiry includes</h3>
              <ul className="content-list">
                <li>Your site location and type of premises</li>
                <li>The service or system you want to discuss</li>
                <li>Operating hours, approximate scope and preferred start date</li>
                <li>Any existing arrangements that need to be considered</li>
              </ul>
            </div>
          </div>

          <form id="enquiry" onSubmit={handleSubmit}>
            <label htmlFor="name">Your name</label>
            <input
              autoComplete="name"
              id="name"
              name="name"
              placeholder="Full name"
              required
              value={formData.name}
              onChange={(e) => setFormData({ ...formData, name: e.target.value })}
            />

            <div className="form-row">
              <div>
                <label htmlFor="email">Email address</label>
                <input
                  autoComplete="email"
                  id="email"
                  name="email"
                  placeholder="you@company.com"
                  required
                  type="email"
                  value={formData.email}
                  onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                />
              </div>
              <div>
                <label htmlFor="interest">I’m interested in</label>
                <select
                  id="interest"
                  name="interest"
                  value={formData.interest}
                  onChange={(e) => setFormData({ ...formData, interest: e.target.value })}
                >
                  <option>Security personnel</option>
                  <option>Electronic security</option>
                  <option>Manpower and facility support</option>
                  <option>Personal and event security</option>
                  <option>CCTV systems</option>
                  <option>Fire alarm systems</option>
                  <option>Career enquiry</option>
                  <option>Access control systems</option>
                  <option>System maintenance</option>
                  <option>General enquiry</option>
                </select>
              </div>
            </div>

            <label htmlFor="message">Your requirements</label>
            <textarea
              id="message"
              placeholder="Location, type of premises and the support you need"
              rows="3"
              value={formData.message}
              onChange={(e) => setFormData({ ...formData, message: e.target.value })}
            />

            <button className="button" type="submit">
              Preview enquiry <span>↗</span>
            </button>
            <small>Demo form: entries are not sent or stored. Please use sample details.</small>
            {formStatus && (
              <p id="form-status" role="status">
                {formStatus}
              </p>
            )}
          </form>
        </div>
      </section>

      <section className="wrap section contact-address">
        <div>
          <div className="eyebrow">LOCATION</div>
          <h2>
            Talegaon Dabhade.<br />
            Pune, Maharashtra.
          </h2>
          <p>
            Shop No. 27, Ecoshoppy, Amenity Building, near DY Patil College, Varale Campus, Varale Road, Maval,
            Talegaon Dabhade, Maharashtra 410507.
          </p>
          <a
            className="inline-link"
            href="https://www.google.com/maps/search/?api=1&query=18.7480523%2C73.6909699"
            rel="noopener noreferrer"
            target="_blank"
          >
            View published location on Maps ↗
          </a>
        </div>
        <div>
          <div className="eyebrow">DIRECT CONTACT</div>
          <h3>Prefer a conversation?</h3>
          <p>
            Phone: <a href="tel:+918048046850">080 4804 6850</a>
            <br />
            Email: <a href="mailto:onnsecure1@gmail.com">onnsecure1@gmail.com</a>
          </p>
          <a
            className="button dark"
            href="https://wa.me/917073528438"
            rel="noopener noreferrer"
            target="_blank"
          >
            Open WhatsApp ↗
          </a>
        </div>
      </section>

      <section className="wrap section faq-section">
        <div>
          <div className="eyebrow">USEFUL TO KNOW</div>
          <h2>Choose the right route.</h2>
        </div>
        <div className="faq-list">
          <details>
            <summary>
              I am looking for a role. Where should I start?
              <span aria-hidden="true" className="plus">+</span>
            </summary>
            <div className="faq-answer">
              <p>
                Visit Careers to explore sample roles and try the recruitment demo. Contact ONN directly to ask whether
                suitable vacancies are currently available.
              </p>
            </div>
          </details>

          <details>
            <summary>
              Can I request a quotation here?
              <span aria-hidden="true" className="plus">+</span>
            </summary>
            <div className="faq-answer">
              <p>
                The enquiry form demonstrates the intended experience only. Use the verified phone, email or WhatsApp
                links on this page to contact ONN directly.
              </p>
            </div>
          </details>

          <details>
            <summary>
              What happens after a real service enquiry?
              <span aria-hidden="true" className="plus">+</span>
            </summary>
            <div className="faq-answer">
              <p>
                ONN will need to clarify your requirement and confirm the scope. A quotation or deployment should follow
                that discussion; this demo does not promise response times or availability.
              </p>
            </div>
          </details>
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

