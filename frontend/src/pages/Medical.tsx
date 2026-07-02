import { Link } from "react-router-dom";
import { Heart, Activity, Shield, Clock } from "lucide-react";
import AnimatedSection, {
  AnimatedStagger,
  AnimatedItem,
  CardMotion,
} from "@/components/AnimatedSection";
import AppScreenshot from "@/components/AppScreenshot";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

const featureIcons = [Heart, Activity, Shield, Clock];

export default function Medical() {
  const { lang } = useLanguage();
  const features = txt.medical.features;

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 max-w-5xl mx-auto">
        <AnimatedSection variant="fadeIn">
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.medical.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px]">
            {txt.medical.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Screenshot */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection variant="scaleIn">
          <AppScreenshot
            src="/screenshots/images/medical-record.png"
            alt="medical records dashboard"
            variant="vertical-bottom"
          />
        </AnimatedSection>
      </section>

      {/* Features Grid */}
      <section className="px-6 py-16 max-w-5xl mx-auto">
        <AnimatedStagger
          className="grid grid-cols-1 md:grid-cols-2 gap-6"
          staggerDelay={0.1}
          variant="slideUp"
        >
          {features.map((f, i) => {
            const MedIcon = featureIcons[i] || Heart;
            return (
            <AnimatedItem key={f.title.en} variant="slideUp">
              <CardMotion>
                <div className="bg-[#091413] border border-[#285A48] rounded-lg p-6 hover:border-[#408A71] hover:shadow-glow transition-all duration-300 h-full">
                  <MedIcon className="w-6 h-6 text-[#408A71]" />
                  <h3 className="text-lg text-[#B0E4CC] font-semibold lowercase mt-3">
                    {f.title[lang]}
                  </h3>
                  <p className="text-sm text-[#408A71] mt-2">{f.desc[lang]}</p>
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
            {txt.medical.ctaH2[lang]}
          </h2>
          <Link
            to="/login"
            className="inline-block bg-[#B0E4CC] text-[#091413] px-10 py-4 rounded-md font-medium text-lg hover:scale-[1.02] active:scale-[0.98] transition-transform mt-8 lowercase"
          >
            {txt.medical.cta[lang]}
          </Link>
        </AnimatedSection>
      </section>
    </div>
  );
}
