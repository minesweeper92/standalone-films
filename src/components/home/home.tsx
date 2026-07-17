"use client";

import Image from "next/image";
import Link from "next/link";
import { useEffect, useRef } from "react";
import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { films } from "@/data/films";
import { FilmCard } from "@/components/films/film-card";

const services = ["Content & Reels", "Short Films", "Series", "Feature Films"];

export function Home() {
  const root = useRef<HTMLElement>(null); const rail = useRef<HTMLDivElement>(null);
  useEffect(() => { if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return; gsap.registerPlugin(ScrollTrigger); const context = gsap.context(() => {
    gsap.from(".hero-line", { yPercent: 112, duration: 1.2, stagger: 0.13, ease: "power4.out", delay: 0.32 });
    gsap.utils.toArray<HTMLElement>("[data-reveal]").forEach((node) => gsap.from(node, { y: 30, opacity: 0, duration: 0.85, ease: "power3.out", scrollTrigger: { trigger: node, start: "top 86%" } }));
    const track = rail.current; if (track && window.innerWidth > 780) gsap.to(track, { x: () => -(track.scrollWidth - window.innerWidth + 64), ease: "none", scrollTrigger: { trigger: ".film-rail", start: "top top", end: () => `+=${track.scrollWidth - window.innerWidth + 64}`, pin: true, scrub: 0.55, invalidateOnRefresh: true } });
    gsap.utils.toArray<HTMLElement>("[data-count]").forEach((node) => { const target = Number(node.dataset.count); gsap.fromTo(node, { innerText: 0 }, { innerText: target, duration: 1.35, snap: { innerText: 1 }, ease: "power2.out", scrollTrigger: { trigger: node, start: "top 85%" } }); });
  }, root); return () => context.revert(); }, []);
  return <main ref={root} id="main">
    <section className="hero"><video className="hero-video" src="https://assets.mixkit.co/videos/4828/4828-720.mp4" autoPlay muted loop playsInline preload="metadata" /><div className="hero-veil" /><div className="shell hero-content"><p className="eyebrow"><b /> Independent Film Studio · Est. 2025</p><h1><span><em className="hero-line">Stories worth</em></span><span><em className="hero-line accent">standing alone</em></span><span><em className="hero-line">for.</em></span></h1><p className="hero-copy">A new independent studio building a slate of reels, short films, series, and feature films — for audiences who don&apos;t follow the crowd either.</p><div className="hero-actions"><Link className="button red" href="/films">Watch the slate <span>→</span></Link><Link className="button ghost" href="/contact">Work with us</Link></div></div><div className="hero-ticker">Now in development <i /> Northbound · Feature <i /> After Hours · Series <i /> Last Light · Short <span>Scroll ↓</span></div></section>
    <Marquee items={["Standalone Films", "Independent Storytelling", "Reels · Shorts · Series · Features", "Stories worth standing alone for"]} />
    <section className="manifesto section shell"><p className="eyebrow" data-reveal>The studio</p><h2 data-reveal>We make films the way films should be made — <i>patiently, deliberately,</i> and only the ones we cannot stop thinking about.</h2><Link className="arrow-link" href="/about" data-reveal>Read the full story →</Link></section>
    <section className="showreel section"><div className="shell"><p className="eyebrow" data-reveal>Studio reel · 2025</p><h2 data-reveal>Two minutes of us.</h2><div className="reel-frame" data-reveal><Image src="https://images.pexels.com/photos/1024967/pexels-photo-1024967.jpeg?auto=compress&cs=tinysrgb&w=1920" alt="A cinematic studio still" fill sizes="(max-width: 1100px) 100vw, 1320px" /><div className="reel-play">▶<small>Play reel</small></div><p>02:14 <i /> Standalone Films</p></div></div></section>
    <section className="film-rail"><div className="shell rail-head"><div><p className="eyebrow">Selected work</p><h2>The slate.</h2></div><Link className="arrow-link" href="/films">See all films →</Link></div><div className="rail-track" ref={rail}>{films.map((film) => <FilmCard film={film} key={film.slug} />)}</div></section>
    <section className="services section shell"><p className="eyebrow" data-reveal>What we make</p><h2 data-reveal>Four formats. <i>One vision.</i></h2><ol>{services.map((service, index) => <li key={service} data-reveal><span>0{index + 1}</span><Link href="/services">{service}<b>→</b></Link><small>{["Short-form work for brands, artists, and platforms.", "Festival-grade narratives. Tightly told.", "Episodic storytelling for streaming and beyond.", "The big swings. Theatrical ambitions."][index]}</small></li>)}</ol></section>
    <section className="stats shell"><div data-reveal><strong data-count="6">0</strong><span>Projects in the pipeline</span></div><div data-reveal><strong data-count="4">0</strong><span>Formats we work in</span></div><div data-reveal><strong>∞</strong><span>Stories worth telling</span></div><div data-reveal><strong>1</strong><span>Independent studio</span></div></section>
    <Marquee reverse items={["Now Streaming Soon", "Pitch us your story", "Now Streaming Soon", "Pitch us your story"]} />
    <section className="cta section"><div className="shell"><p className="eyebrow">Get in touch</p><h2>Got a story we should be making?</h2><p>We&apos;re always reading. Send a pitch, a script, a one-pager — or just a conversation.</p><Link className="button black" href="/contact">Pitch us →</Link></div></section>
  </main>;
}

function Marquee({ items, reverse = false }: { items: string[]; reverse?: boolean }) { return <div className={reverse ? "marquee reverse" : "marquee"} aria-hidden="true"><div>{[...items, ...items].map((item, index) => <span key={`${item}-${index}`}>{item}<b>✦</b></span>)}</div></div>; }
