import type { Metadata } from "next";
import { FilmIndex } from "@/components/films/film-index";
import { films } from "@/data/films";

export const metadata: Metadata = { title: "Films", description: "A growing slate of reels, short films, series, and feature films from Standalone Films.", alternates: { canonical: "/films" } };

export default function FilmsPage() {
  return <main id="main" className="page-shell">
    <section className="page-hero shell">
      <p className="eyebrow"><b />Selected work</p>
      <h1>The <i>slate.</i></h1>
      <p>Stories in motion — from short-form work to features in development.</p>
    </section>
    <section className="shell films-index" aria-label="Film index"><FilmIndex films={films} /></section>
  </main>;
}
