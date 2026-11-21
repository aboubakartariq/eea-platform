import Image from "next/image";

/** "Olympiad" in each language the platform speaks, slowly circling the EEA seal. */
const WORDS = [
  { code: "EN", lang: "en", word: "Olympiad" },
  { code: "AR", lang: "ar", word: "أولمبياد" },
  { code: "MS", lang: "ms", word: "Olimpiad" },
  { code: "TR", lang: "tr", word: "Olimpiyat" },
  { code: "JA", lang: "ja", word: "オリンピアード" },
  { code: "NL", lang: "nl", word: "Olympiade" },
  { code: "FR", lang: "fr", word: "Olympiade" },
  { code: "RU", lang: "ru", word: "Олимпиада" },
];

export function OlympiadRing({ label }: { label: string }) {
  return (
    <figure className="relative mx-auto aspect-square w-full max-w-[30rem] px-2" aria-label={label}>
      {/* orbits */}
      <div className="absolute inset-[6%] rounded-full border border-white/10" aria-hidden />
      <div className="absolute inset-[22%] rounded-full border border-dashed border-gold/40" aria-hidden />
      <div className="absolute inset-[34%] rounded-full bg-white/5 ring-1 ring-white/10" aria-hidden />
      {/* seal */}
      <div className="absolute inset-[37%] grid place-items-center rounded-full bg-white shadow-[0_0_80px_rgba(247,148,29,0.35)]">
        <Image src="/brand/eea-seal.svg" alt="" width={140} height={140} className="w-[78%]" priority />
      </div>
      {/* words */}
      <ul className="absolute inset-0 [--ring-r:37%] sm:[--ring-r:44%] animate-[spin_90s_linear_infinite] motion-reduce:animate-none" dir="ltr">
        {WORDS.map((w, i) => {
          const a = (i / WORDS.length) * 2 * Math.PI;
          const sin = Math.sin(a).toFixed(4);
          const cos = Math.cos(a).toFixed(4);
          return (
            <li key={w.code} className="absolute -translate-x-1/2 -translate-y-1/2" style={{ left: `calc(50% + ${sin} * var(--ring-r))`, top: `calc(50% - ${cos} * var(--ring-r))` }}>
              <div>
                <div className="animate-[spin_90s_linear_infinite_reverse] motion-reduce:animate-none">
                  <span className="block rounded-xl bg-navy-800/80 px-2.5 py-1.5 sm:rounded-2xl sm:px-3.5 sm:py-2 text-center ring-1 ring-white/15 backdrop-blur-sm">
                    <span lang={w.lang} className="block font-display text-sm font-extrabold whitespace-nowrap text-white sm:text-lg">{w.word}</span>
                    <span className="block text-[0.65rem] font-semibold tracking-[0.2em] text-gold">{w.code}</span>
                  </span>
                </div>
              </div>
            </li>
          );
        })}
      </ul>
    </figure>
  );
}
