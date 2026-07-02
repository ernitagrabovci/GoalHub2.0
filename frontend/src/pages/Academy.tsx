import { Link } from "react-router-dom";
import AnimatedSection, {
  AnimatedStagger,
  AnimatedItem,
  CardMotion,
} from "@/components/AnimatedSection";
import AppScreenshot from "@/components/AppScreenshot";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

const images = [
  "/screenshots/images/academy.png",
  "/screenshots/images/akademia/skena-e-re.png",
  "/screenshots/images/akademia/tavolina-e-taktikave.png",
];

export default function Academy() {
  const { lang } = useLanguage();
  const blocks = txt.academy.blocks;

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 max-w-5xl mx-auto">
        <AnimatedSection variant="fadeIn">
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.academy.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px]">
            {txt.academy.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Feature Blocks */}
      <section className="px-6 py-16 max-w-7xl mx-auto space-y-24">
        {blocks.map((block, index) => (
          <AnimatedSection
            key={block.title.en}
            variant={index % 2 === 0 ? "slideLeft" : "slideRight"}
          >
            <div className="grid grid-cols-1 md:grid-cols-5 gap-8 md:gap-12 items-center">
              <div className={`${index % 2 === 1 ? "md:order-2 " : ""}md:col-span-2`}>
                <h3 className="text-2xl font-bold text-[#B0E4CC] lowercase">
                  {block.title[lang]}
                </h3>
                <p className="text-sm text-[#408A71]/80 mt-3">
                  {block.body[lang]}
                </p>
                <ul className="mt-4 space-y-3">
                  {block.bullets[lang].map((b) => (
                    <li key={b} className="flex items-center gap-2 text-sm">
                      <img src="/screenshots/images/goalstack_logo-removebg-preview.png" className="w-6 h-6 flex-shrink-0" />
                      <span className="text-[#408A71]">{b}</span>
                    </li>
                  ))}
                </ul>
              </div>
              <div className={`${index % 2 === 1 ? "md:order-1 " : ""}md:col-span-3`}>
                <AppScreenshot src={images[index]} alt={block.title.en} variant={["diagonal", "diagonal-alt", "vertical-top"][index]} />
              </div>
            </div>
          </AnimatedSection>
        ))}
      </section>

      {/* CTA */}
      <section className="px-6 py-24 text-center">
        <AnimatedSection variant="zoomIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.academy.ctaH2[lang]}
          </h2>
          <Link
            to="/login"
            className="inline-block bg-[#B0E4CC] text-[#091413] px-10 py-4 rounded-md font-medium text-lg hover:scale-[1.02] active:scale-[0.98] transition-transform mt-8 lowercase"
          >
            {txt.academy.cta[lang]}
          </Link>
        </AnimatedSection>
      </section>
    </div>
  );
}
