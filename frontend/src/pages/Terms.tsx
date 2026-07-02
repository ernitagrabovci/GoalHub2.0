import AnimatedSection from "@/components/AnimatedSection";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

export default function Terms() {
  const { lang, t } = useLanguage();

  return (
    <div className="pt-16">
      <section className="px-6 pt-20 max-w-3xl mx-auto pb-24">
        <AnimatedSection>
          <h1 className="text-5xl font-bold text-[#B0E4CC] lowercase">
            {txt.terms.h1[lang]}
          </h1>
        </AnimatedSection>

        <div className="mt-16 space-y-12">
          {txt.terms.sections.map((section) => (
            <AnimatedSection key={section.title.en}>
              <h2 className="text-2xl font-bold text-[#B0E4CC] lowercase">
                {section.title[lang]}
              </h2>
              <p className="text-base text-[#408A71]/80 mt-4 leading-relaxed">
                {section.body[lang]}
              </p>
            </AnimatedSection>
          ))}
        </div>
      </section>
    </div>
  );
}
