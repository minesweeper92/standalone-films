import type { Metadata } from "next";
import { ContactForm } from "@/components/contact/contact-form";

export const metadata: Metadata = { title: "Contact", description: "Start a conversation with Standalone Films.", alternates: { canonical: "/contact" } };

export default function ContactPage() {
  return <main id="main" className="page-shell"><section className="page-hero shell"><p className="eyebrow"><b />Get in touch</p><h1>Got a story we should be <i>making?</i></h1><p>We are always reading. Send a pitch, a script, a one-pager — or just the beginning of a conversation.</p></section><section className="shell contact-layout"><aside><p className="eyebrow"><b />Elsewhere</p><a href="mailto:hello@standalonefilms.com">hello@standalonefilms.com</a><p>Based wherever the story takes us.</p><p className="contact-note">For scripts and pitches, a concise note and a link is perfect. Please don’t send unsolicited attachments.</p></aside><ContactForm /></section></main>;
}
