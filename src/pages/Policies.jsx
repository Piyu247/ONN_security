import React, { useEffect } from 'react';
import { Link } from 'react-router-dom';

export default function Policies() {
  useEffect(() => {
    document.title = 'Policies & demo information | ONN Security';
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
          <div className="eyebrow">POLICIES &amp; DEMO INFORMATION</div>
          <h1>A clear understanding.</h1>
          <p>How this demonstration works, and what needs approval before launch.</p>
        </div>
      </section>

      <section className="wrap section policy-copy">
        <h2>Demo enquiries &amp; applications</h2>
        <p>
          Forms on this demo do not send or store enquiries or applications. A CV selected in the recruitment journey
          stays on your device. Please use sample details.
        </p>
        <h2>External contact links</h2>
        <p>
          Phone, email and WhatsApp links open external services. Any information you choose to send there is handled by
          the destination service and the recipient.
        </p>
        <h2>Illustrative content</h2>
        <p>
          Jobs are sample roles, sector descriptions are potential use cases, and product categories are enquiry-only.
          Availability and specifications must be confirmed with ONN. Stock video does not show ONN staff or premises.
        </p>
        <h2>Before a production launch</h2>
        <p>
          ONN must approve its privacy notice, application consent, data retention and deletion process, service terms
          and any applicable product policies. This page explains the demo; it is not an approved ONN legal policy.
        </p>
        <Link className="button dark" to="/contact.html">
          Contact ONN ↗
        </Link>
      </section>
    </>
  );
}

