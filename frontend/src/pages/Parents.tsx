import { Link } from "react-router-dom";
import { motion } from "framer-motion";
import { Target } from "lucide-react";
import AnimatedSection from "@/components/AnimatedSection";
import AppScreenshot from "@/components/AppScreenshot";
import { useLanguage } from "@/i18n/LanguageContext";
import { t as txt } from "@/i18n/translations";

function ActionItemsMock({ lang }: { lang: "sq" | "en" }) {
  const p = txt.parents.workOn.priorities;
  const items = [
    { action: lang === "sq" ? "praktiko penalltitë" : "practice penalties", priority: p.high[lang] },
    { action: lang === "sq" ? "përmirëso kontrollin e parë" : "improve first touch", priority: p.medium[lang] },
    { action: lang === "sq" ? "puno për qëndrueshmëri" : "work on stamina", priority: p.low[lang] },
  ];

  return (
    <div className="bg-[#0D1F1C] border border-[#285A48] rounded-lg p-6 max-w-lg mx-auto space-y-4">
      {items.map((item) => (
        <div
          key={item.action}
          className="flex items-center gap-3 bg-[#091413] rounded-md px-4 py-3"
        >
          <img src="/screenshots/images/goalstack_logo-removebg-preview.png" className="w-6 h-6 flex-shrink-0" />
          <span className="text-sm text-[#B0E4CC] flex-1">{item.action}</span>
          <span className="text-xs text-[#B0E4CC] border border-[#285A48] rounded-full px-2 py-0.5 lowercase">
            {item.priority}
          </span>
        </div>
      ))}
    </div>
  );
}

function ParentMessagesMock() {
  return (
    <div className="bg-[#0D1F1C] border border-[#285A48] rounded-lg p-6 max-w-lg mx-auto">
      <div className="space-y-4">
        <div className="flex justify-end">
          <div>
            <div className="bg-[#091413] border border-[#285A48] rounded-lg rounded-br-none px-4 py-3 inline-block max-w-[80%]">
              <p className="text-sm text-[#408A71]">
                hi coach, how did leo do in training this week?
              </p>
            </div>
            <p className="text-[10px] text-[#408A71] mt-1 mr-1 text-right">
              sarah — 10:30am
            </p>
          </div>
        </div>
        <div>
          <div className="bg-[#285A48] rounded-lg rounded-bl-none px-4 py-3 inline-block max-w-[80%]">
            <p className="text-sm text-[#B0E4CC]">
              hi sarah! leo has been excellent. his work rate is outstanding and
              he&apos;s really clicking with the new formation.
            </p>
          </div>
          <p className="text-[10px] text-[#408A71] mt-1 ml-1">
            coach martin — 11:15am
          </p>
        </div>
      </div>
    </div>
  );
}

export default function Parents() {
  const { lang } = useLanguage();

  return (
    <div className="pt-16">
      {/* Hero */}
      <section className="px-6 pt-20 max-w-5xl mx-auto">
        <AnimatedSection>
          <h1 className="text-5xl md:text-7xl font-bold text-[#B0E4CC] lowercase tracking-tight">
            {txt.parents.h1[lang]}
          </h1>
          <p className="text-lg text-[#408A71]/80 mt-6 max-w-[600px]">
            {txt.parents.subtitle[lang]}
          </p>
        </AnimatedSection>
      </section>

      {/* Match Reports */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.parents.reports.h2[lang]}
          </h2>
          <p className="text-sm text-[#408A71]/80 mt-2 max-w-[500px] mx-auto">
            {txt.parents.reports.desc[lang]}
          </p>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <div className="mt-8">
            <AppScreenshot
              src="/screenshots/images/parent-dashboard.png"
              alt="parent dashboard"
              variant="diagonal"
            />
          </div>
        </AnimatedSection>
      </section>

      {/* Progress Timeline */}
      <section className="px-6 py-16 max-w-7xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.parents.progress.h2[lang]}
          </h2>
          <p className="text-sm text-[#408A71]/80 mt-2 max-w-[500px] mx-auto">
            {txt.parents.progress.desc[lang]}
          </p>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <div className="mt-8">
            <AppScreenshot
              src="/screenshots/images/parents-child-profile.png"
              alt="child progress profile"
              variant="vertical-bottom"
            />
          </div>
        </AnimatedSection>
      </section>

      {/* Know What to Work On */}
      <section className="px-6 py-16 max-w-5xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.parents.workOn.h2[lang]}
          </h2>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <motion.div
            className="mt-8"
            whileHover={{ scale: 1.02 }}
            transition={{ duration: 0.2 }}
          >
            <ActionItemsMock lang={lang} />
          </motion.div>
        </AnimatedSection>
      </section>

      {/* Direct Communication */}
      <section className="px-6 py-16 max-w-5xl mx-auto">
        <AnimatedSection className="text-center" variant="fadeIn">
          <h2 className="text-3xl font-bold text-[#B0E4CC] lowercase">
            {txt.parents.communication.h2[lang]}
          </h2>
        </AnimatedSection>
        <AnimatedSection delay={0.15} variant="scaleIn">
          <motion.div
            className="mt-8"
            whileHover={{ scale: 1.02 }}
            transition={{ duration: 0.2 }}
          >
            <ParentMessagesMock />
          </motion.div>
        </AnimatedSection>
      </section>

      {/* CTA */}
      <section className="px-6 py-24 text-center">
        <AnimatedSection>
          <Link
            to="/login"
            className="inline-block bg-[#B0E4CC] text-[#091413] px-10 py-4 rounded-md font-medium text-lg hover:scale-[1.02] active:scale-[0.98] transition-transform lowercase"
          >
            {txt.parents.cta[lang]}
          </Link>
        </AnimatedSection>
      </section>
    </div>
  );
}
