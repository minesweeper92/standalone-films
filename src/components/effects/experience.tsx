"use client";

import Lenis from "lenis";
import { useEffect, useState } from "react";

export function Experience() {
  const [loaded, setLoaded] = useState(false);
  useEffect(() => {
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const done = window.setTimeout(() => setLoaded(true), reduced ? 80 : 2100);
    if (reduced) return () => window.clearTimeout(done);
    const lenis = new Lenis({ lerp: 0.09, duration: 1.1 });
    let frame = requestAnimationFrame(function raf(time) { lenis.raf(time); frame = requestAnimationFrame(raf); });
    return () => { window.clearTimeout(done); cancelAnimationFrame(frame); lenis.destroy(); };
  }, []);
  return <><div className={loaded ? "preloader is-done" : "preloader"} aria-hidden="true"><div className="loader-word"><span>Standalone</span><small>FILMS</small></div><div className="loader-line" /></div><div className="grain" aria-hidden="true" /></>;
}
