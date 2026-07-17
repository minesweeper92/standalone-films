"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useState } from "react";

const links = [{ href: "/about", label: "About" }, { href: "/films", label: "Films" }, { href: "/services", label: "Services" }];

export function Header() {
  const [open, setOpen] = useState(false);
  const pathname = usePathname();
  return <header className={open ? "site-header is-menu-open" : "site-header"}>
    <div className="shell header-inner">
      <Link className="wordmark" href="/" onClick={() => setOpen(false)}><span>Standalone</span><small>films</small></Link>
      <button className="nav-toggle" type="button" aria-label={open ? "Close navigation" : "Open navigation"} aria-expanded={open} aria-controls="site-navigation" onClick={() => setOpen(!open)}><span /><span /><span /></button>
      <nav id="site-navigation" className={open ? "nav is-open" : "nav"} aria-label="Primary navigation">
        <div className="nav-links">{links.map((link) => <Link key={link.href} className={pathname === link.href ? "active" : ""} href={link.href} onClick={() => setOpen(false)}>{link.label}</Link>)}</div>
        <Link className="nav-cta" href="/contact" onClick={() => setOpen(false)}>Pitch us <span>↗</span></Link>
      </nav>
    </div>
  </header>;
}
