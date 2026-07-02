import { Link } from "react-router-dom";
import { Target, Clock, BarChart3, BookOpen } from "lucide-react";
import AnimatedSection, {
  AnimatedStagger,
  AnimatedItem,
  CardMotion,
} from "@/components/AnimatedSection";
import AppScreenshot from "@/components/AppScreenshot";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

const categoryIcons = [Target, Clock, BarChart3, BookOpen];

const statsNums = ["100+", "12", "5k+", "94%"];

export default function Drills() {
  const { lang } = useLanguage();
  const categories = txt.drills.categories.items;
  const statsData = txt.drills.stats;

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 max-w-5xl mx-auto">
        <AnimatedSection variant="fadeIn">
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.drills.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px]">
            {txt.drills.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Stats */}
      <section className="px-6 py-12 max-w-4xl mx-auto">
        <AnimatedStagger
          className="grid grid-cols-2 md:grid-cols-4 gap-6"
          staggerDelay={0.08}
          variant="scaleIn"
        >
          {statsData.map((s, i) => (
            <AnimatedItem key={s.label.en} variant="scaleIn">
              <CardMotion>
                <div className="bg-[#091413] border border-[#285A48] rounded-lg p-6 text-center hover:border-[#408A71] hover:shadow-glow transition-all duration-300">
                  <p className="font-mono text-3xl text-[#B0E4CC]">{statsNums[i]}</p>
                  <p className="text-xs text-[#408A71] lowercase mt-1">{s.label[lang]}</p>
                </div>
              </CardMotion>
            </AnimatedItem>
          ))}
        </AnimatedStagger>
      </section>

      {/* Drill screenshot */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection variant="scaleIn">
          <AppScreenshot
            src="/screenshots/images/drills.png"
            alt="goalhub drill library"
            variant="vertical-top"
          />
        </AnimatedSection>
      </section>

      {/* Categories */}
      <section className="px-6 py-16 max-w-5xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.drills.categories.h2[lang]}
          </h2>
        </AnimatedSection>

        <AnimatedStagger
          className="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12"
          staggerDelay={0.1}
          variant="slideUp"
        >
          {categories.map((c, i) => {
            const CatIcon = categoryIcons[i] || Target;
            return (
            <AnimatedItem key={c.title.en} variant="slideUp">
              <CardMotion>
                <div className="bg-[#091413] border border-[#285A48] rounded-lg p-6 hover:border-[#408A71] hover:shadow-glow transition-all duration-300">
                  <CatIcon className="w-6 h-6 text-[#408A71]" />
                  <h3 className="text-lg text-[#B0E4CC] font-semibold lowercase mt-3">
                    {c.title[lang]}
                  </h3>
                  <p className="text-sm text-[#408A71] mt-2">{c.desc[lang]}</p>
                </div>
              </CardMotion>
            </AnimatedItem>
          );})}
        </AnimatedStagger>
      </section>

      {/* CTA */}
      <section className="px-6 py-24 text-center">
        <AnimatedSection variant="zoomIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.drills.ctaH2[lang]}
          </h2>
          <Link
            to="/login"
            className="inline-block bg-[#B0E4CC] text-[#091413] px-10 py-4 rounded-md font-medium text-lg hover:scale-[1.02] active:scale-[0.98] transition-transform mt-8 lowercase"
          >
            {txt.drills.cta[lang]}
          </Link>
        </AnimatedSection>
      </section>
    </div>
  );
}
