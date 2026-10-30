import React, { useState, useEffect, useRef } from 'react';
import { Link, useSearchParams } from 'react-router-dom';

const roleData = [
  {
    name: 'Security Officer',
    description: 'Support access-point duties, visitor movement and site observation.',
    duties: [
      'Follow the agreed visitor and entry procedures.',
      'Record observations and communicate concerns.',
      'Contribute to clear shift handovers.'
    ]
  },
  {
    name: 'Security Supervisor',
    description: 'Coordinate daily duties and support communication across the site team.',
    duties: [
      'Coordinate duties and briefings.',
      'Support records and handovers.',
      'Raise operational concerns through agreed channels.'
    ]
  },
  {
    name: 'Facility Support Associate',
    description: 'Support housekeeping and day-to-day site requirements.',
    duties: [
      'Carry out assigned housekeeping or support tasks.',
      'Follow site instructions and use equipment responsibly.',
      'Report maintenance or service issues.'
    ]
  }
];

export default function Recruitment() {
  const [searchParams] = useSearchParams();
  let roleIndex = parseInt(searchParams.get('role'), 10);
  if (isNaN(roleIndex) || roleIndex < 0 || roleIndex > 2) {
    roleIndex = 0;
  }
  const currentRole = roleData[roleIndex];

  useEffect(() => {
    document.title = 'Recruitment | ONN Security';
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) {
      metaDesc.setAttribute('content', 'A simple application experience, from role selection to review.');
    }
  }, []);

  // Form states: 0 = details, 1 = review, 2 = complete
  const [step, setStep] = useState(0);

  const [formData, setFormData] = useState({
    fullName: '',
    email: '',
    phone: '',
    city: '',
    experience: 'New to the field',
    cvFile: null,
    consent: false
  });

  const [fileError, setFileError] = useState('');
  const completeRef = useRef(null);
  const fullNameRef = useRef(null);
  const confirmBtnRef = useRef(null);

  const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      const ok = file.size <= 5 * 1024 * 1024 && /\.(pdf|doc|docx)$/i.test(file.name);
      if (!ok) {
        setFileError('Select a PDF, DOC or DOCX file up to 5 MB.');
        setFormData((prev) => ({ ...prev, cvFile: null }));
      } else {
        setFileError('');
        setFormData((prev) => ({ ...prev, cvFile: file }));
      }
    } else {
      setFileError('');
      setFormData((prev) => ({ ...prev, cvFile: null }));
    }
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    if (fileError) return;
    setStep(1);
    setTimeout(() => {
      confirmBtnRef.current?.focus();
    }, 50);
  };

  const handleEdit = () => {
    setStep(0);
    setTimeout(() => {
      fullNameRef.current?.focus();
    }, 50);
  };

  const handleConfirm = () => {
    setStep(2);
    setTimeout(() => {
      completeRef.current?.focus();
    }, 50);
  };

  return (
    <>
      <section className="page-intro">
        <div className="wrap">
          <div className="eyebrow">RECRUITMENT PORTAL</div>
          <h1>
            Take the<br />
            <em>first step.</em>
          </h1>
          <p>A simple application experience, from role selection to review.</p>
        </div>
      </section>

      <section className="wrap section application-layout">
        <aside>
          <Link className="inline-link" to="/careers.html">
            ← Back to careers
          </Link>
          <h2 id="role-heading">{currentRole.name}</h2>
          <p id="role-description">{currentRole.description}</p>
          <ul className="content-list" id="role-duties">
            {currentRole.duties.map((duty, idx) => (
              <li key={idx}>{duty}</li>
            ))}
          </ul>
          <div className="demo-note">Sample role. No live vacancy is implied.</div>
          <h3>Before you begin</h3>
          <p>Use sample contact information for this demo. A selected CV stays on your device and is not uploaded.</p>
          <p>Live eligibility, location, salary and shift details require ONN confirmation.</p>
          <details className="sector-brief">
            <summary>
              How the review step works <span aria-hidden="true" className="plus">+</span>
            </summary>
            <p>
              Review the selected role, contact details, experience and CV filename. Use “Edit details” to correct
              anything before completing the demo.
            </p>
          </details>
        </aside>

        <div className="application-panel">
          <ol aria-label="Application progress" className="progress-steps">
            <li className={step > 0 ? 'complete' : ''} aria-current={step === 0 ? 'step' : undefined}>
              01 Details
            </li>
            <li className={step > 1 ? 'complete' : ''} aria-current={step === 1 ? 'step' : undefined}>
              02 Review
            </li>
            <li className={step === 2 ? 'complete' : ''} aria-current={step === 2 ? 'step' : undefined}>
              03 Complete
            </li>
          </ol>

          {step === 0 && (
            <form id="application" onSubmit={handleSubmit}>
              <div className="form-row">
                <div>
                  <label htmlFor="full-name">Full name *</label>
                  <input
                    ref={fullNameRef}
                    autoComplete="name"
                    id="full-name"
                    maxLength={100}
                    required
                    value={formData.fullName}
                    onChange={(e) => setFormData({ ...formData, fullName: e.target.value })}
                  />
                </div>
                <div>
                  <label htmlFor="app-email">Email *</label>
                  <input
                    autoComplete="email"
                    id="app-email"
                    required
                    type="email"
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                  />
                </div>
              </div>

              <div className="form-row">
                <div>
                  <label htmlFor="phone">Phone number *</label>
                  <input
                    autoComplete="tel"
                    id="phone"
                    pattern="[+0-9 ()-]{7,20}"
                    required
                    type="tel"
                    value={formData.phone}
                    onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                  />
                </div>
                <div>
                  <label htmlFor="city">City *</label>
                  <input
                    id="city"
                    maxLength={80}
                    required
                    value={formData.city}
                    onChange={(e) => setFormData({ ...formData, city: e.target.value })}
                  />
                </div>
              </div>

              <label htmlFor="experience">Relevant experience</label>
              <select
                id="experience"
                value={formData.experience}
                onChange={(e) => setFormData({ ...formData, experience: e.target.value })}
              >
                <option>New to the field</option>
                <option>Less than 1 year</option>
                <option>1–3 years</option>
                <option>More than 3 years</option>
              </select>

              <label htmlFor="cv">CV / Resume (optional · PDF, DOC, DOCX · up to 5 MB)</label>
              <input accept=".pdf,.doc,.docx" id="cv" type="file" onChange={handleFileChange} />
              <p id="file-error" role="alert" style={{ color: fileError ? 'var(--red)' : 'inherit' }}>
                {fileError}
              </p>

              <label className="consent">
                <input
                  id="demo-consent"
                  required
                  type="checkbox"
                  checked={formData.consent}
                  onChange={(e) => setFormData({ ...formData, consent: e.target.checked })}
                />{' '}
                I understand this is a demo and my application will not be sent.
              </label>

              <button className="button dark" type="submit">
                Review application ↗
              </button>
            </form>
          )}

          {step === 1 && (
            <div id="application-review">
              <h2>Review your details.</h2>
              <dl id="review-fields">
                <dt>Role</dt>
                <dd>{currentRole.name}</dd>
                <dt>Name</dt>
                <dd>{formData.fullName}</dd>
                <dt>Email</dt>
                <dd>{formData.email}</dd>
                <dt>Phone</dt>
                <dd>{formData.phone}</dd>
                <dt>City</dt>
                <dd>{formData.city}</dd>
                <dt>Experience</dt>
                <dd>{formData.experience}</dd>
                <dt>CV</dt>
                <dd>{formData.cvFile ? formData.cvFile.name : 'Not selected'}</dd>
              </dl>
              <div className="actions">
                <button ref={confirmBtnRef} className="button dark" id="confirm-application" onClick={handleConfirm}>
                  Complete demo ↗
                </button>
                <button type="button" className="inline-link" id="edit-application" onClick={handleEdit}>
                  Edit details
                </button>
              </div>
            </div>
          )}

          {step === 2 && (
            <div ref={completeRef} id="application-complete" role="status" tabIndex={-1}>
              <div className="success-mark">✓</div>
              <h2>You’ve reached the final step.</h2>
              <p>
                Demo completed. No application or CV was submitted or stored. Live recruitment requires secure
                submission, applicant privacy information and an authorised ONN review process.
              </p>
              <Link className="button dark" to="/careers.html">
                Back to careers ↗
              </Link>
            </div>
          )}
        </div>
      </section>

      <section className="wrap recruitment-bottom">
        <div className="eyebrow">A CLEAR PROCESS</div>
        <p>
          Role-specific eligibility, work location, shifts and compensation must be confirmed by ONN. Please do not
          enter identity documents or other sensitive information into this demonstration.
        </p>
      </section>
    </>
  );
}

