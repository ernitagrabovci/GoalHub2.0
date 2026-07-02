import { Link } from "react-router-dom";
import { CreditCard, TrendingUp, Users, FileText } from "lucide-react";
import AnimatedSection, {
  AnimatedStagger,
  AnimatedItem,
  CardMotion,
} from "@/components/AnimatedSection";
import AppScreenshot from "@/components/AppScreenshot";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

const paymentIcons = [CreditCard, TrendingUp, Users, FileText];

export default function Payments() {
  const { lang } = useLanguage();
  const features = txt.payments.features;
  const faq = txt.payments.faq;

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 max-w-5xl mx-auto">
        <AnimatedSection variant="fadeIn">
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.payments.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px]">
            {txt.payments.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Screenshot */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection variant="scaleIn">
          <AppScreenshot
            src="/screenshots/images/payments.png"
            alt="payments dashboard"
            variant="horizontal-left"
          />
        </AnimatedSection>
      </section>

      {/* Features Grid */}
      <section className="px-6 py-16 max-w-5xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {lang === "sq" ? "gjithçka për faturimin" : "everything billing"}
          </h2>
        </AnimatedSection>

        <AnimatedStagger
          className="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12"
          staggerDelay={0.1}
          variant="slideUp"
        >
          {features.map((f, i) => {
            const PayIcon = paymentIcons[i] || CreditCard;
            return (
            <AnimatedItem key={f.title.en} variant="slideUp">
              <CardMotion>
                <div className="bg-[#091413] border border-[#285A48] rounded-lg p-6 hover:border-[#408A71] hover:shadow-glow transition-all duration-300 h-full">
                  <PayIcon className="w-6 h-6 text-[#408A71]" />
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

      {/* FAQ */}
      <section className="px-6 py-16 max-w-3xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {lang === "sq" ? "pyetje rreth faturimit" : "billing questions"}
          </h2>
        </AnimatedSection>

        <div className="mt-8 space-y-3">
          {faq.map((item) => (
            <details
              key={item.q.en}
              className="bg-[#091413] border border-[#285A48] rounded-lg group open:border-[#408A71] transition-colors duration-300"
            >
              <summary className="px-6 py-4 cursor-pointer text-[#B0E4CC] text-base lowercase list-none flex items-center justify-between">
                {item.q[lang]}
                <span className="text-[#408A71] group-open:rotate-180 transition-transform duration-300">
                  ▼
                </span>
              </summary>
              <div className="px-6 pb-4 text-sm text-[#408A71] border-t border-[#285A48] pt-3 -mt-1">
                {item.a[lang]}
              </div>
            </details>
          ))}
        </div>
      </section>

      {/* CTA */}
      <section className="px-6 py-24 text-center">
        <AnimatedSection variant="zoomIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.payments.ctaH2[lang]}
          </h2>
          <Link
            to="/pricing"
            className="inline-block bg-[#B0E4CC] text-[#091413] px-10 py-4 rounded-md font-medium text-lg hover:scale-[1.02] active:scale-[0.98] transition-transform mt-8 lowercase"
          >
            {txt.payments.cta[lang]}
          </Link>
        </AnimatedSection>
      </section>
    </div>
  );
}
