"use client";

import { FormEvent, useState } from "react";

type Status = "idle" | "sending" | "sent" | "error";

export function ContactForm() {
  const [status, setStatus] = useState<Status>("idle");
  const [message, setMessage] = useState("");

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    setStatus("sending");
    const form = event.currentTarget;
    const response = await fetch("/api/contact", { method: "POST", body: new FormData(form) });
    const body: unknown = await response.json().catch(() => null);
    const detail = typeof body === "object" && body !== null && "message" in body && typeof body.message === "string" ? body.message : "Something went wrong. Please try again.";
    if (!response.ok) { setStatus("error"); setMessage(detail); return; }
    form.reset(); setStatus("sent"); setMessage(detail);
  }

  return <form className="contact-form" onSubmit={submit}>
    <div className="form-row"><label htmlFor="name">Name</label><input id="name" name="name" autoComplete="name" required /></div>
    <div className="form-row"><label htmlFor="email">Email</label><input id="email" name="email" type="email" autoComplete="email" required /></div>
    <div className="form-row"><label htmlFor="project">What are you bringing?</label><select id="project" name="project" defaultValue=""><option value="" disabled>Select one</option><option>Film or series</option><option>Brand film or reel</option><option>Collaboration</option><option>Something else</option></select></div>
    <div className="form-row"><label htmlFor="message">Tell us a little more</label><textarea id="message" name="message" rows={6} required /></div>
    <button className="button red" type="submit" disabled={status === "sending"}>{status === "sending" ? "Sending…" : "Send it →"}</button>
    {status !== "idle" && <p className={status === "sent" ? "form-message is-success" : "form-message"} role="status">{message}</p>}
  </form>;
}
