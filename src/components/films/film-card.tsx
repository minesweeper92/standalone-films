"use client";

import Image from "next/image";
import Link from "next/link";
import { useRef, useState } from "react";
import { categoryLabels } from "@/data/films";
import type { Film } from "@/types/film";

export function FilmCard({ film }: { film: Film }) {
  const [active, setActive] = useState(false); const video = useRef<HTMLVideoElement>(null);
  function enter() { setActive(true); const node = video.current; if (node) { node.src ||= film.videoUrl; void node.play().catch(() => undefined); } }
  function leave() { setActive(false); video.current?.pause(); }
  return <Link href={`/films/${film.slug}`} className={active ? "film-card is-active" : "film-card"} onMouseEnter={enter} onMouseLeave={leave} onFocus={enter} onBlur={leave}>
    <div className="film-media"><Image src={film.posterUrl} alt={`Still from ${film.title}`} fill sizes="(max-width: 700px) 90vw, (max-width: 1100px) 60vw, 38vw" /><video ref={video} muted loop playsInline preload="none" aria-hidden="true" /><span className="watch-chip">Watch</span></div>
    <p className="film-meta">{categoryLabels[film.category]} <i>·</i> {film.year} <i>·</i> {film.runtime}</p><h3>{film.title}</h3>
  </Link>;
}
