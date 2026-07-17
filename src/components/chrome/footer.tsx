import Link from "next/link";

export function Footer() {
  return <footer className="site-footer"><div className="shell footer-grid"><div><Link className="wordmark footer-mark" href="/"><span>Standalone</span><small>films</small></Link><p>Independent stories, told well.</p></div><nav aria-label="Footer navigation"><Link href="/about">About</Link><Link href="/films">Films</Link><Link href="/services">Services</Link><Link href="/contact">Contact</Link></nav><div className="footer-bottom"><span>© {new Date().getFullYear()} Standalone Films</span><span>Instagram · YouTube · Vimeo · LinkedIn</span></div></div></footer>;
}
