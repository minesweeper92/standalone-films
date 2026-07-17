import Link from "next/link";

export default function NotFound() { return <main id="main" className="not-found"><p className="eyebrow"><b />404</p><h1>This scene<br />doesn’t <i>exist.</i></h1><p>The page you’re looking for didn’t make the final cut.</p><Link className="button red" href="/">Back to the beginning →</Link></main>; }
