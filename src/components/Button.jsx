import React from 'react';
import { Link } from 'react-router-dom';

export default function Button({ to, href, onClick, children, className = '', dark = false, small = false, type = 'button' }) {
  const classes = ['button', dark ? 'dark' : '', small ? 'small' : '', className].filter(Boolean).join(' ');

  if (to) {
    return (
      <Link to={to} className={classes} onClick={onClick}>
        {children}
      </Link>
    );
  }

  if (href) {
    return (
      <a href={href} className={classes} onClick={onClick} target={href.startsWith('http') ? '_blank' : undefined} rel={href.startsWith('http') ? 'noopener noreferrer' : undefined}>
        {children}
      </a>
    );
  }

  return (
    <button type={type} className={classes} onClick={onClick}>
      {children}
    </button>
  );
}

