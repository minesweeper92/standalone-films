import { NextResponse } from "next/server";

function field(value: FormDataEntryValue | null): string { return typeof value === "string" ? value.trim() : ""; }

export async function POST(request: Request) {
  const form = await request.formData();
  const name = field(form.get("name")); const email = field(form.get("email")); const project = field(form.get("project")); const message = field(form.get("message"));
  if (!name || !email || !message) return NextResponse.json({ message: "Please complete your name, email, and message." }, { status: 400 });
  if (!process.env.RESEND_API_KEY) return NextResponse.json({ message: "Thanks — the form is being connected. Please email hello@standalonefilms.com in the meantime." }, { status: 503 });
  const response = await fetch("https://api.resend.com/emails", { method: "POST", headers: { Authorization: `Bearer ${process.env.RESEND_API_KEY}`, "Content-Type": "application/json" }, body: JSON.stringify({ from: "Standalone Films <contact@standalonefilms.com>", to: ["hello@standalonefilms.com"], reply_to: email, subject: `New enquiry from ${name}`, text: `Name: ${name}\nEmail: ${email}\nProject: ${project || "Not specified"}\n\n${message}` }) });
  if (!response.ok) return NextResponse.json({ message: "We couldn’t send that just now. Please email hello@standalonefilms.com." }, { status: 502 });
  return NextResponse.json({ message: "Received. We’ll be in touch soon." });
}
