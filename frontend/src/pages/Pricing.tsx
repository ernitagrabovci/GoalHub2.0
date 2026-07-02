import { Link } from "react-router-dom";
import AnimatedSection, { CardMotion } from "@/components/AnimatedSection";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

export default function Pricing() {
  const { lang, t } = useLanguage();

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 text-center max-w-5xl mx-auto">
        <AnimatedSection>
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.pricing.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px] mx-auto">
            {txt.pricing.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Pricing Cards */}
      <section className="px-6 py-16 max-w-6xl mx-auto">
        <AnimatedSection className="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch" variant="scaleIn">
          {txt.pricing.tiers.map((tier) => (
            <CardMotion key={tier.name.en} scale={1.03}>
              <div
                className={`relative bg-[#091413] border rounded-lg p-8 flex flex-col hover:border-[#408A71] transition-all duration-300 ${
                  tier.highlighted
                    ? "border-[#408A71] shadow-glow-strong"
                    : "border-[#285A48]"
                }`}
              >
                {tier.highlighted && (
                  <span className="absolute -top-3 right-6 text-xs text-[#091413] bg-[#B0E4CC] px-2 py-1 rounded-full font-medium">
                    {t("më popullori", "most popular")}
                  </span>
                )}
                <h3 className="text-sm text-[#408A71] uppercase tracking-wider lowercase">
                  {tier.name[lang]}
                </h3>
                <p className="font-mono text-4xl text-[#B0E4CC] mt-3">
                  {tier.price[lang]}
                </p>
                <p className="text-sm text-[#408A71] mt-2">{tier.audience[lang]}</p>
                <ul className="mt-6 space-y-3 flex-1">
                  {tier.features[lang].map((f: string) => (
                    <li key={f} className="flex items-center gap-2 text-sm">
                      <img src="/screenshots/images/goalstack_logo-removebg-preview.png" className="w-6 h-6 flex-shrink-0" />
                      <span className="text-[#408A71]">{f}</span>
                    </li>
                  ))}
                </ul>
                <Link
                  to={tier.name.en === "Enterprise" ? "/contact" : "/signup"}
                  className={`block text-center mt-8 py-2.5 rounded-md font-medium text-sm lowercase transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] ${
                    tier.highlighted
                      ? "bg-[#B0E4CC] text-[#091413]"
                      : "border border-[#285A48] text-[#B0E4CC] hover:border-[#408A71]"
                  }`}
                >
                  {tier.cta[lang]}
                </Link>
              </div>
            </CardMotion>
          ))}
        </AnimatedSection>
        <p className="text-center text-xs text-[#408A71]/60 mt-8">
          {txt.pricing.cta.guarantee[lang]}
        </p>
      </section>

      {/* Bottom CTA */}
      <section className="px-6 py-24 text-center">
        <AnimatedSection>
          <p className="text-sm text-[#408A71]/80">
            {txt.pricing.cta.note[lang]}
          </p>
          <Link
            to="/login"
            className="inline-block bg-[#B0E4CC] text-[#091413] px-10 py-4 rounded-md font-medium text-lg mt-6 lowercase hover:scale-[1.02] active:scale-[0.98] transition-transform"
          >
            {txt.pricing.cta.btn[lang]}
          </Link>
        </AnimatedSection>
      </section>
    </div>
  );
}
