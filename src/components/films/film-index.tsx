"use client";

import { useState } from "react";
import { FilmCard } from "@/components/films/film-card";
import { categoryLabels } from "@/data/films";
import type { Film, FilmCategory } from "@/types/film";

const filters: ReadonlyArray<{ value: "all" | FilmCategory; label: string }> = [
  { value: "all", label: "All work" },
  { value: "reel", label: categoryLabels.reel },
  { value: "short-film", label: categoryLabels["short-film"] },
  { value: "series", label: categoryLabels.series },
  { value: "feature", label: categoryLabels.feature },
];

export function FilmIndex({ films }: { films: readonly Film[] }) {
  const [filter, setFilter] = useState<"all" | FilmCategory>("all");
  const visible = filter === "all" ? films : films.filter((film) => film.category === filter);

  return <>
    <div className="film-filters" aria-label="Filter films">
      {filters.map((item) => <button key={item.value} type="button" className={filter === item.value ? "is-selected" : ""} aria-pressed={filter === item.value} onClick={() => setFilter(item.value)}>{item.label}</button>)}
    </div>
    <p className="result-count" aria-live="polite">{visible.length} {visible.length === 1 ? "film" : "films"}</p>
    <div className="film-grid">
      {visible.map((film) => <FilmCard key={film.slug} film={film} />)}
    </div>
  </>;
}
