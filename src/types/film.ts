export type FilmCategory = "reel" | "short-film" | "series" | "feature";

export type Film = {
  slug: string;
  title: string;
  excerpt: string;
  synopsis: string;
  category: FilmCategory;
  year: string;
  runtime: string;
  videoUrl: string;
  posterUrl: string;
  director: string;
};
