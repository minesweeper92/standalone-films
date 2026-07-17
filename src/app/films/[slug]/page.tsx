import type { Metadata } from "next";
import Image from "next/image";
import Link from "next/link";
import { notFound } from "next/navigation";
import { categoryLabels, films } from "@/data/films";

function findFilm(slug: string) { return films.find((film) => film.slug === slug); }

export function generateStaticParams() { return films.map(({ slug }) => ({ slug })); }

export async function generateMetadata({ params }: { params: Promise<{ slug: string }> }): Promise<Metadata> {
  const film = findFilm((await params).slug);
  if (!film) return { title: "Film not found" };
  return { title: film.title, description: film.excerpt, alternates: { canonical: `/films/${film.slug}` }, openGraph: { title: film.title, description: film.excerpt, images: [{ url: film.posterUrl }] } };
}

export default async function FilmPage({ params }: { params: Promise<{ slug: string }> }) {
  const film = findFilm((await params).slug);
  if (!film) notFound();
  const next = films[(films.findIndex((item) => item.slug === film.slug) + 1) % films.length];
  const movieJsonLd = { "@context": "https://schema.org", "@type": "Movie", name: film.title, description: film.synopsis, director: { "@type": "Organization", name: film.director }, image: film.posterUrl };
  return <main id="main" className="film-page">
    <section className="film-detail-hero">
      <Image src={film.posterUrl} alt={`Still from ${film.title}`} fill priority sizes="100vw" />
      <div className="film-detail-veil" />
      <div className="shell film-detail-copy"><p className="eyebrow"><b />{categoryLabels[film.category]}</p><h1>{film.title}</h1><p className="film-detail-meta">{film.year} <i>·</i> {film.runtime} <i>·</i> A film by {film.director}</p></div>
    </section>
    <section className="section shell film-summary"><p className="eyebrow"><b />The story</p><h2>{film.synopsis}</h2><p>{film.excerpt}</p><a className="button red" href={film.videoUrl} target="_blank" rel="noreferrer">Watch the film ↗</a></section>
    <section className="section film-next"><div className="shell"><p className="eyebrow"><b />Next up</p><Link href={`/films/${next.slug}`} className="next-film"><Image src={next.posterUrl} alt={`Still from ${next.title}`} fill sizes="(max-width: 760px) 100vw, 55vw" /><span><small>{categoryLabels[next.category]}</small><strong>{next.title}</strong><b>View film →</b></span></Link></div></section>
    <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(movieJsonLd) }} />
  </main>;
}
