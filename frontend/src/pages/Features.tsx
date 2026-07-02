import { Link } from "react-router-dom";
import AnimatedSection from "@/components/AnimatedSection";
import AppScreenshot from "@/components/AppScreenshot";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

/* ─── Feature screenshots ─── */
const featureVisuals: Record<string, string> = {
  matchstats: "/screenshots/images/matches.png",
  playercard: "/screenshots/images/liste-of-players.png",
  progress: "/screenshots/images/player-ratings.png",
  formation: "/screenshots/images/my-team.png",
  parent: "/screenshots/images/parent-dashboard.png",
  admin: "/screenshots/images/dashboard.png",
};

const visualKeys = ["matchstats", "playercard", "progress", "formation", "parent", "admin"];
const variantOrder = ["vertical-top", "horizontal-right", "diagonal", "vertical-bottom", "diagonal-alt", "horizontal-left"];

export default function Features() {
  const { lang, t } = useLanguage();

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 text-center max-w-5xl mx-auto">
        <AnimatedSection>
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.features.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px] mx-auto">
            {txt.features.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Feature Blocks */}
      <section className="px-6 py-16 max-w-7xl mx-auto space-y-24">
        {txt.featuresBlocks.map((block, index) => (
          <AnimatedSection key={block.title.en} variant={index % 2 === 0 ? "slideLeft" : "slideRight"}>
            <div className="grid grid-cols-1 md:grid-cols-5 gap-8 md:gap-12 items-center">
              <div className={`${index % 2 === 1 ? "md:order-2 " : ""}md:col-span-2`}>
                <h3 className="text-2xl font-bold text-[#B0E4CC] lowercase">
                  {block.title[lang]}
                </h3>
                <p className="text-sm text-[#408A71]/80 mt-3">
                  {block.body[lang]}
                </p>
                <ul className="mt-4 space-y-3">
                  {block.bullets[lang].map((b: string) => (
                    <li key={b} className="flex items-center gap-2 text-sm">
                      <img src="/screenshots/images/goalstack_logo-removebg-preview.png" className="w-6 h-6 flex-shrink-0" />
                      <span className="text-[#408A71]">{b}</span>
                    </li>
                  ))}
                </ul>
              </div>

              <div className={`${index % 2 === 1 ? "md:order-1 " : ""}md:col-span-3`}>
                <AppScreenshot
                  src={featureVisuals[visualKeys[index]]}
                  alt={block.title[lang]}
                  variant={variantOrder[index] as any}
                />
              </div>
            </div>
          </AnimatedSection>
        ))}
      </section>

      {/* Bottom CTA */}
      <section className="px-6 py-24 text-center max-w-3xl mx-auto">
        <AnimatedSection variant="zoomIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {t("shikoje në veprim", "see it in action")}
          </h2>
          <Link
            to="/login"
            className="inline-block bg-[#B0E4CC] text-[#091413] px-8 py-3 rounded-md font-medium hover:scale-[1.02] active:scale-[0.98] transition-transform mt-6 lowercase"
          >
            {t("filloni tani", "get started")}
          </Link>
        </AnimatedSection>
      </section>
    </div>
  );
}
