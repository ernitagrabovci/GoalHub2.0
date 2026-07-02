import { Eye, User, Zap } from "lucide-react";
import AnimatedSection, {
  AnimatedStagger,
  AnimatedItem,
  CardMotion,
} from "@/components/AnimatedSection";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

const valueIcons = [Eye, User, Zap];

export default function About() {
  const { lang, t } = useLanguage();

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 max-w-5xl mx-auto">
        <AnimatedSection variant="fadeIn">
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.about.h1[lang]}
          </h1>
        </AnimatedSection>
      </section>

      {/* Story */}
      <section className="px-6 py-16 max-w-4xl mx-auto">
        <AnimatedSection variant="scaleIn">
          <p className="text-lg md:text-xl text-[#408A71]/80 leading-relaxed mx-auto">
            {txt.about.story[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Values */}
      <section className="px-6 py-16 max-w-5xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {t("vlerat tona", "our values")}
          </h2>
        </AnimatedSection>

        <AnimatedStagger
          className="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12"
          staggerDelay={0.1}
          variant="scaleIn"
        >
          {txt.about.values.map((v, i) => {
            const Icon = valueIcons[i] || User;
            return (
            <AnimatedItem key={v.title.en} variant="scaleIn">
              <CardMotion>
                <div className="bg-[#091413] border border-[#285A48] rounded-lg p-6 hover:border-[#408A71] hover:shadow-glow transition-all duration-300">
                  <Icon className="w-6 h-6 text-[#408A71]" />
                  <h3 className="text-lg text-[#B0E4CC] font-semibold lowercase mt-3">
                    {v.title[lang]}
                  </h3>
                  <p className="text-sm text-[#408A71] mt-2">{v.text[lang]}</p>
                </div>
              </CardMotion>
            </AnimatedItem>
          );})}
        </AnimatedStagger>
      </section>

      {/* Tech */}
      <section className="px-6 py-16 max-w-4xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {t("teknologjia", "technology")}
          </h2>
          <p className="text-base text-[#408A71]/80 mt-4 leading-relaxed">
            {txt.about.tech[lang]}
          </p>
        </AnimatedSection>
      </section>
    </div>
  );
}
