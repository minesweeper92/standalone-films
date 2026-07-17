import type { Metadata } from "next";
import Link from "next/link";

export const metadata: Metadata = { title: "Services", description: "Standalone Films makes reels, short films, series, and feature films.", alternates: { canonical: "/services" } };

const formats = [
  ["01", "Content & reels", "Distinctive short-form films for brands and culture — high craft, short runtime, no wasted frames."],
  ["02", "Short films", "A complete thought in one sitting. We develop and make narrative shorts with a point of view."],
  ["03", "Series", "Worlds with room to breathe. From anthology concepts to long-form episodic storytelling."],
  ["04", "Feature films", "Ambitious, intimate cinema built from the first conversation through to the final grade."],
] as const;

export default function ServicesPage() {
  return <main id="main" className="page-shell"><section className="page-hero shell"><p className="eyebrow"><b />What we make</p><h1>Four formats.<br /><i>One vision.</i></h1><p>We take on projects where the story can carry the craft — and the craft can give the story a longer life.</p></section><section className="shell formats-list">{formats.map(([number, title, copy]) => <article key={number}><span>{number}</span><div><h2>{title}</h2><p>{copy}</p></div><Link className="arrow-link" href="/contact">Talk to us →</Link></article>)}</section><section className="section cta"><div className="shell"><p className="eyebrow"><b />Bring us in early</p><h2>Have something worth <i>making?</i></h2><p>From a loose spark to a locked script, we’d love to hear what you are sitting on.</p><Link className="button black" href="/contact">Pitch us →</Link></div></section></main>;
}
