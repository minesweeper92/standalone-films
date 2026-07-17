import type { Metadata } from "next";
import Image from "next/image";
import Link from "next/link";

export const metadata: Metadata = { title: "About", description: "Meet Standalone Films, an independent studio made for patient, deliberate storytelling.", alternates: { canonical: "/about" } };

export default function AboutPage() {
  return <main id="main" className="page-shell">
    <section className="page-hero shell"><p className="eyebrow"><b />The studio</p><h1>Films that <i>stay</i> with you.</h1><p>Standalone Films is an independent studio for stories with a pulse — the ones that leave something behind after the credits.</p></section>
    <section className="about-image"><Image src="https://images.pexels.com/photos/7130560/pexels-photo-7130560.jpeg?auto=compress&cs=tinysrgb&w=1800" alt="A film set in warm evening light" fill sizes="100vw" /></section>
    <section className="section shell two-column"><div><p className="eyebrow"><b />Our point of view</p><h2>Not content. <i>Cinema.</i></h2></div><div><p>We make work with the patience to look twice. Work that makes room for quiet, for texture, and for the strange particular details that make a story true.</p><p>Our slate moves across reels, short films, series, and features. The format changes; the standard does not.</p><Link className="arrow-link" href="/contact">Start a conversation →</Link></div></section>
    <section className="section values"><div className="shell"><p className="eyebrow"><b />What holds</p><div className="value-list"><article><span>01</span><h3>Stay curious</h3><p>We look for the detail that keeps a familiar story from becoming a predictable one.</p></article><article><span>02</span><h3>Take the time</h3><p>We believe the best creative choices arrive when there is room to make them properly.</p></article><article><span>03</span><h3>Make it matter</h3><p>Every frame needs a reason to be there. The rest belongs on the cutting-room floor.</p></article></div></div></section>
  </main>;
}
