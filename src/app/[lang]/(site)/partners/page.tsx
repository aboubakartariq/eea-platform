import type { Metadata } from "next";
import { BadgeCheck, Building2, FileSpreadsheet, Globe2, GraduationCap, HandCoins, Languages, Library, MonitorSmartphone, Scale } from "lucide-react";
import { LinkButton } from "@/components/ui/button";
import { Faq } from "@/components/ui/misc";
import { OlympiadRing } from "@/components/partners/olympiad-ring";
import { PartnerForm } from "./partner-form";
import { getI18n, getLocale, pageMetadata } from "@/i18n/server";
import { localePath } from "@/i18n/config";

export async function generateMetadata(): Promise<Metadata> {
  const [base, locale] = await Promise.all([pageMetadata("partners", "/partners"), getLocale()]);
  // A ready-made picture for link previews when the page is shared on social media.
  const image = { url: `/og/partners-${locale}.png`, width: 1200, height: 630, alt: String(base.title) };
  return {
    ...base,
    openGraph: { type: "website", title: String(base.title), description: base.description ?? undefined, url: localePath(locale, "/partners"), images: [image] },
    twitter: { card: "summary_large_image", title: String(base.title), description: base.description ?? undefined, images: [image.url] },
  };
}

const typeIcons = { country: Globe2, schools: GraduationCap, organisations: Building2, sponsors: HandCoins } as const;
const typeAccent = {
  country: "bg-gold text-navy-900",
  schools: "bg-brand-blue text-white",
  organisations: "bg-navy-600 text-white",
  sponsors: "bg-magenta text-white",
} as const;
const platformIcons = [Languages, MonitorSmartphone, Library, Scale, BadgeCheck, FileSpreadsheet];

export default async function PartnersPage() {
  const { t } = await getI18n();
  const p = t.partners;
  return (
    <>
      {/* Hero */}
      <section className="relative overflow-hidden bg-navy-900 text-white">
        <div className="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_80%_40%,rgba(0,114,188,0.35),transparent_55%)]" aria-hidden />
        <div className="container-page relative grid items-center gap-12 py-16 lg:grid-cols-[1.05fr_1fr] lg:py-24">
          <div>
            <p className="font-display text-sm font-semibold text-gold">{p.eyebrow}</p>
            <h1 className="mt-4 font-display text-4xl leading-[1.05] font-extrabold text-balance text-white sm:text-5xl lg:text-6xl">{p.title}</h1>
            <p className="mt-6 max-w-xl text-lg leading-relaxed text-navy-100">{p.intro}</p>
            <div className="mt-9 flex flex-wrap gap-3">
              <LinkButton href="#enquiry" variant="gold" size="lg">{p.cta}</LinkButton>
              <a href="#how" className="inline-flex items-center rounded-full px-6 py-3 font-semibold text-white ring-1 ring-white/30 transition-colors hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-gold focus-visible:outline-none">
                {p.ctaSecondary}
              </a>
            </div>
          </div>
          <OlympiadRing label={p.ringLabel} />
        </div>
      </section>

      {/* Partner types */}
      <section className="py-20">
        <div className="container-page">
          <div className="max-w-2xl">
            <h2 className="font-display text-3xl font-extrabold sm:text-4xl">{p.typesTitle}</h2>
            <p className="mt-3 text-lg text-muted">{p.typesIntro}</p>
          </div>
          <div className="mt-12 grid gap-6 md:grid-cols-2">
            {p.types.map((ty) => {
              const key = ty.key as keyof typeof typeIcons;
              const Icon = typeIcons[key] ?? Globe2;
              return (
                <article key={ty.key} className="flex gap-5 rounded-[var(--radius-card)] border border-line bg-white p-7">
                  <span className={`grid size-14 shrink-0 place-items-center rounded-2xl ${typeAccent[key]}`}>
                    <Icon className="size-7" aria-hidden strokeWidth={1.8} />
                  </span>
                  <div>
                    <h3 className="text-xl font-bold">{ty.title}</h3>
                    <p className="mt-2 leading-relaxed text-muted">{ty.text}</p>
                    <ul className="mt-4 space-y-2 text-sm">
                      {ty.points.map((pt) => (
                        <li key={pt} className="flex gap-2">
                          <BadgeCheck className="mt-0.5 size-4 shrink-0 text-emerald-600" aria-hidden />
                          <span>{pt}</span>
                        </li>
                      ))}
                    </ul>
                  </div>
                </article>
              );
            })}
          </div>
        </div>
      </section>

      {/* Platform */}
      <section className="bg-surface py-20">
        <div className="container-page">
          <div className="max-w-2xl">
            <h2 className="font-display text-3xl font-extrabold sm:text-4xl">{p.platformTitle}</h2>
            <p className="mt-3 text-lg text-muted">{p.platformIntro}</p>
          </div>
          <dl className="mt-12 grid gap-x-10 gap-y-9 sm:grid-cols-2 lg:grid-cols-3">
            {p.platform.map((x, i) => {
              const Icon = platformIcons[i] ?? BadgeCheck;
              return (
                <div key={x.title} className="border-s-2 border-gold ps-5">
                  <dt className="flex items-center gap-2.5 text-lg font-bold text-navy-900">
                    <Icon className="size-5 text-navy-600" aria-hidden />
                    {x.title}
                  </dt>
                  <dd className="mt-2 leading-relaxed text-muted">{x.text}</dd>
                </div>
              );
            })}
          </dl>
        </div>
      </section>

      {/* Steps */}
      <section id="how" className="scroll-mt-24 py-20">
        <div className="container-page">
          <h2 className="font-display text-3xl font-extrabold sm:text-4xl">{p.stepsTitle}</h2>
          <ol className="mt-12 grid gap-8 md:grid-cols-4">
            {p.steps.map((s, i) => (
              <li key={s.title} className="relative">
                <span className="grid size-12 place-items-center rounded-full bg-navy-900 font-display text-lg font-extrabold text-gold">{i + 1}</span>
                {i < p.steps.length - 1 && <span className="absolute top-6 start-14 end-0 hidden h-px bg-line md:block" aria-hidden />}
                <h3 className="mt-5 text-lg font-bold">{s.title}</h3>
                <p className="mt-2 leading-relaxed text-muted">{s.text}</p>
              </li>
            ))}
          </ol>
        </div>
      </section>

      {/* Enquiry */}
      <section id="enquiry" className="scroll-mt-24 bg-navy-900 py-20">
        <div className="container-page grid gap-10 lg:grid-cols-[1fr_1.5fr]">
          <div className="text-white">
            <h2 className="font-display text-3xl font-extrabold text-white sm:text-4xl">{p.formTitle}</h2>
            <p className="mt-4 text-lg leading-relaxed text-navy-100">{p.formIntro}</p>
          </div>
          <div className="relative rounded-[1.75rem] bg-white p-6 sm:p-10">
            <PartnerForm />
          </div>
        </div>
      </section>

      {/* FAQ */}
      <section className="py-20">
        <div className="container-page max-w-3xl">
          <h2 className="font-display text-3xl font-extrabold sm:text-4xl">{p.faqTitle}</h2>
          <div className="mt-8">
            <Faq items={p.faqs} />
          </div>
        </div>
      </section>
    </>
  );
}
