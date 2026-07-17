import type { Metadata } from "next";
import { Anton, Caveat, Fraunces, Inter } from "next/font/google";
import "./globals.css";
import "./mobile-nav.css";
import { Header } from "@/components/chrome/header";
import { Footer } from "@/components/chrome/footer";
import { Experience } from "@/components/effects/experience";

const anton = Anton({ variable: "--font-display", weight: "400", subsets: ["latin"] });
const caveat = Caveat({ variable: "--font-hand", weight: ["500", "700"], subsets: ["latin"] });
const fraunces = Fraunces({ variable: "--font-serif", weight: ["400", "600", "800"], subsets: ["latin"] });
const inter = Inter({ variable: "--font-body", subsets: ["latin"] });
export const metadata: Metadata = { metadataBase: new URL("https://standalonefilms.com"), title: { default: "Standalone Films — Independent stories, told well.", template: "%s · Standalone Films" }, description: "Standalone Films is an independent studio producing reels, short films, series, and feature films.", alternates: { canonical: "/" }, openGraph: { type: "website", siteName: "Standalone Films", title: "Standalone Films", description: "Independent stories, told well." }, twitter: { card: "summary_large_image" } };
export default function RootLayout({ children }: Readonly<{ children: React.ReactNode }>) { return <html lang="en" className={`${anton.variable} ${caveat.variable} ${fraunces.variable} ${inter.variable}`}><body><a className="skip" href="#main">Skip to content</a><Experience /><Header />{children}<Footer /></body></html>; }
